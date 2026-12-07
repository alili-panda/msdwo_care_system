<?php

namespace App\Http\Controllers\socialWorker;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class myCasesController extends Controller
{
    private const REFERRAL_AGENCIES = [
        'Municipal Health Office',
        'DSWD',
        'PNP Women and Children Protection Desk',
    ];

    public function index(Request $request)
    {
        abort_unless($request->user()?->role === 'social_worker', 403);

        $cases = DB::table('vawc_intakes as i')
            ->leftJoin('vawc_victim_survivors as v', 'v.vawc_intake_id', '=', 'i.id')
            ->whereRaw('COALESCE(i.assigned_worker_id, i.created_by) = ?', [$request->user()->id])
            ->select('i.id', 'i.case_number', 'i.referred_admitted_date', 'i.status', 'v.given_name', 'v.last_name')
            ->orderByDesc('i.id')->paginate(10);

        $credentials = $request->session()->pull('client_credentials');

        if ($credentials) {
            $this->ownedCase($request, $credentials['case_id']);
            $credentials['password'] = Crypt::decryptString($credentials['password']);
        }

        return response()->view('social-worker.cases.index', compact('cases', 'credentials'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function create(Request $request): View
    {
        $isAdminIntake = $request->routeIs('admin.cases.create');
        abort_unless($request->user()?->role === ($isAdminIntake ? 'admin' : 'social_worker'), 403);

        $workers = $isAdminIntake
            ? DB::table('users')->where('role', 'social_worker')->orderBy('name')->get(['id', 'name'])
            : collect();

        return view('social-worker.cases.create', [
            'isAdminIntake' => $isAdminIntake,
            'workers' => $workers,
            'referralAgencies' => self::REFERRAL_AGENCIES,
        ]);
    }

    public function clientEmails(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless(in_array($user?->role, ['admin', 'social_worker'], true), 403);

        $search = $request->string('search')->trim()->lower()->limit(255, '')->toString();
        $pattern = strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $emails = DB::table('users')
            ->where('role', 'client')
            ->when($user->role === 'social_worker', fn ($query) => $query->whereExists(fn ($cases) => $cases
                ->selectRaw('1')->from('vawc_intakes')->whereColumn('client_user_id', 'users.id')
                ->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$user->id])))
            ->when($search !== '', fn ($query) => $query->whereRaw("LOWER(email) LIKE ? ESCAPE '!'", ['%'.$pattern.'%']))
            ->orderBy('email')
            ->limit(15)
            ->pluck('email');

        return response()->json($emails)->header('Cache-Control', 'no-store, private');
    }

    private function ownedCase(Request $request, int $case, bool $lockForUpdate = false): object
    {
        abort_unless($request->user()?->role === 'social_worker', 403);

        return DB::table('vawc_intakes')->where('id', $case)
            ->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$request->user()->id])
            ->when($lockForUpdate, fn ($query) => $query->lockForUpdate())->firstOrFail();
    }

    public function edit(Request $request, int $case)
    {
        $intake = $this->ownedCase($request, $case);
        $caseValues = (array) $intake;
        $caseValues['client_email'] = $intake->client_user_id ? DB::table('users')->where('id', $intake->client_user_id)->value('email') : null;
        $caseValues['victim'] = (array) DB::table('vawc_victim_survivors')->where('vawc_intake_id', $case)->first();
        $caseValues['perpetrator'] = (array) DB::table('vawc_perpetrators')->where('vawc_intake_id', $case)->first();
        $caseValues['family'] = [];
        foreach (DB::table('vawc_family_members')->where('vawc_intake_id', $case)->orderBy('position')->get() as $member) {
            $caseValues['family'][$member->position - 1] = (array) $member;
        }

        $clientDocuments = $request->user()->role === 'social_worker'
            ? Storage::disk('local')->files("vawc/client-documents/{$intake->id}")
            : [];
        $documentRequests = DB::table('case_document_requests')->where('vawc_intake_id', $intake->id)
            ->where('client_user_id', $intake->client_user_id)->latest('id')->get();

        return view('social-worker.cases.create', compact('caseValues', 'intake', 'clientDocuments', 'documentRequests'));
    }

    public function requestDocument(Request $request, int $case): RedirectResponse
    {
        $this->ownedCase($request, $case);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $case, $data): void {
            $intake = $this->ownedCase($request, $case, lockForUpdate: true);
            $client = DB::table('users')->where('id', $intake->client_user_id)->lockForUpdate()->first();
            if ($client?->role !== 'client') {
                throw ValidationException::withMessages(['title' => 'Link a client account to this case before requesting a document.']);
            }

            DB::table('case_document_requests')->insert([
                'vawc_intake_id' => $intake->id,
                'client_user_id' => $client->id,
                'requested_by' => $request->user()->id,
                'title' => $data['title'],
                'instructions' => $data['instructions'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('social-worker.cases.edit', $case)->withFragment('client-documents')
            ->with('document_request_success', 'Document request sent to the client portal.');
    }

    public function downloadRequestedDocument(Request $request, int $case, int $documentRequest): StreamedResponse
    {
        $intake = $this->ownedCase($request, $case);
        $submission = DB::table('case_document_requests')->where('id', $documentRequest)
            ->where('vawc_intake_id', $intake->id)->where('client_user_id', $intake->client_user_id)
            ->whereNotNull('submitted_document')->firstOrFail();

        $disk = Storage::disk('local');
        $path = "vawc/client-document-requests/{$submission->id}/{$submission->submitted_document}";
        abort_unless($disk->exists($path), 404);

        return $disk->download($path, Str::after($submission->submitted_document, '_'), [
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function downloadDocument(Request $request, int $case, string $document): StreamedResponse
    {
        abort_unless($request->user()?->role === 'social_worker', 403);
        $intake = $this->ownedCase($request, $case);

        $disk = Storage::disk('local');
        $path = "vawc/client-documents/{$intake->id}/{$document}";
        abort_unless($disk->exists($path), 404);

        return $disk->download($path, Str::after($document, '_'), [
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function update(Request $request, int $case)
    {
        $this->ownedCase($request, $case);

        return $this->persist($request, $case);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $isAdminIntake = $request->routeIs('admin.cases.store');
        abort_unless($request->user()?->role === ($isAdminIntake ? 'admin' : 'social_worker'), 403);

        return $this->persist($request);
    }

    private function persist(Request $request, ?int $case = null)
    {
        if (is_string($request->input('client_email'))) {
            $request->merge(['client_email' => strtolower(trim($request->input('client_email')))]);
        }
        $isAdminIntake = $request->routeIs('admin.cases.store');
        $rules = ['client_email' => ['required', 'email', 'max:255'], 'status' => ['required', Rule::in(['pending', 'in_progress', 'referred', 'resolved', 'closed'])], 'client_status_note' => ['nullable', 'string', 'max:5000'], 'family' => ['nullable', 'array', 'max:10'], 'family.*' => ['array']];
        if ($isAdminIntake) {
            $rules['social_worker_id'] = ['required', 'integer', Rule::exists('users', 'id')->where('role', 'social_worker')];
            $rules['receiving_agency'] = ['nullable', 'string', Rule::in(self::REFERRAL_AGENCIES)];
            $rules['referral_date'] = ['nullable', 'date_format:Y-m-d'];
        }
        $fields = collect(config('vawc.sections'))->flatten(1)
            ->reject(fn ($field) => $field['name'] === 'email')->all();
        foreach ($fields as $field) {
            $rules[$field['name']] = $this->fieldRules($field);
        }
        $rules['case_number'][] = Rule::unique('vawc_intakes', 'case_number')->ignore($case);
        $familyFields = config('vawc.family_fields');
        foreach ($familyFields as $field) {
            $rules['family.*.'.$field['name']] = $this->fieldRules($field);
        }
        $validator = validator($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $familyFields) {
            foreach ((array) $request->input('family', []) as $index => $member) {
                if (! is_array($member)) {
                    continue;
                }

                $memberFields = Arr::only($member, array_column($familyFields, 'name'));
                $hasData = collect($memberFields)->contains(fn ($value) => filled($value));
                if ($hasData && blank($member['name'] ?? null)) {
                    $row = (int) $index + 1;
                    $validator->errors()->add("family.$index.name", "Enter a name for family member $row, or clear that row.");
                }
            }
        });
        $data = $validator->validate();
        $paths = [];
        $issuedCredentials = null;
        try {
            foreach ($fields as $field) {
                if ($field['type'] === 'file' && $request->hasFile($field['name'])) {
                    $path = $request->file($field['name'])->store('vawc/signatures', 'local');
                    if (! $path) {
                        throw new \RuntimeException('Signature upload failed.');
                    }
                    $paths[] = $path;
                    $data[$field['name']] = $path;
                }
            }
            // An empty upload preserves the existing signature on edit.
            foreach ($fields as $field) {
                if ($field['type'] === 'file' && ! $request->hasFile($field['name'])) {
                    unset($data[$field['name']]);
                }
            }
            DB::transaction(function () use ($data, $fields, $request, $case, $isAdminIntake, &$issuedCredentials) {
                $issuedCredentials = null;
                $now = now();
                $intakeKeys = collect($fields)->pluck('name')->filter(fn ($name) => ! str_contains($name, '.'))->all();
                $intake = Arr::only($data, $intakeKeys);
                foreach ($fields as $field) {
                    if ($field['type'] === 'checkbox') {
                        $intake[$field['name']] = (bool) ($data[$field['name']] ?? false);
                    }
                }
                if ($case !== null) {
                    $existing = DB::table('vawc_intakes')->where('id', $case)
                        ->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$request->user()->id])
                        ->lockForUpdate()->firstOrFail();
                    $id = $existing->id;
                    DB::table('vawc_intakes')->where('id', $id)->update(array_merge($intake, ['updated_at' => $now]));
                } else {
                    $workerId = $request->user()->id;
                    if ($isAdminIntake) {
                        $worker = DB::table('users')->where('id', $data['social_worker_id'])->lockForUpdate()->first();
                        if ($worker?->role !== 'social_worker') {
                            throw ValidationException::withMessages(['social_worker_id' => 'Select a valid social worker.']);
                        }
                        $workerId = $worker->id;
                    }
                    $id = DB::table('vawc_intakes')->insertGetId(array_merge($intake, [
                        'created_by' => $request->user()->id, 'created_at' => $now, 'updated_at' => $now,
                        'assigned_worker_id' => $workerId, 'assignment_date' => $now->toDateString(),
                    ]));
                }
                $email = $data['client_email'];
                $name = trim(($data['victim']['given_name'] ?? '').' '.($data['victim']['last_name'] ?? ''));
                $client = User::where('email', $email)->lockForUpdate()->first();
                if ($client && $client->role !== 'client') {
                    throw ValidationException::withMessages(['client_email' => 'Use a client email address. This email belongs to a staff account.']);
                }
                if (! $client) {
                    $password = Str::random(16);
                    $client = new User;
                    $client->forceFill([
                        'name' => $name, 'email' => $email, 'role' => 'client',
                        'password' => $password, 'must_change_password' => true,
                        'temporary_password_expires_at' => $now->copy()->addDays(7),
                    ])->save();
                    $issuedCredentials = ['case_id' => $id, 'name' => $name, 'email' => $email,
                        'password' => Crypt::encryptString($password), 'expires' => $now->copy()->addDays(7)->toDateTimeString()];
                }
                $status = $data['status'];
                if ($isAdminIntake && isset($data['receiving_agency'])) {
                    DB::table('case_referrals')->insert([
                        'vawc_intake_id' => $id,
                        'receiving_agency' => $data['receiving_agency'],
                        'referral_date' => $data['referral_date'] ?? $now->toDateString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    if (in_array($status, ['pending', 'in_progress'], true)) {
                        $status = 'referred';
                    }
                }

                DB::table('vawc_intakes')->where('id', $id)->update([
                    'client_user_id' => $client->id, 'status' => $status,
                    'client_status_note' => $data['client_status_note'] ?? null,
                ]);
                foreach (['victim' => 'vawc_victim_survivors', 'perpetrator' => 'vawc_perpetrators'] as $group => $table) {
                    $keys = collect($fields)->pluck('name')->filter(fn ($name) => str_starts_with($name, "$group."))
                        ->map(fn ($name) => substr($name, strlen($group) + 1))->all();
                    $record = Arr::only($data[$group] ?? [], $keys);
                    if ($group === 'perpetrator' && ! collect($record)->contains(fn ($value) => $value !== null && $value !== '')) {
                        DB::table($table)->where('vawc_intake_id', $id)->delete();

                        continue;
                    }
                    $existingChild = DB::table($table)->where('vawc_intake_id', $id)->first();
                    if ($existingChild) {
                        DB::table($table)->where('id', $existingChild->id)->update(array_merge($record, ['updated_at' => $now]));
                    } else {
                        DB::table($table)->insert(array_merge($record, ['vawc_intake_id' => $id, 'created_at' => $now, 'updated_at' => $now]));
                    }
                }
                DB::table('vawc_family_members')->where('vawc_intake_id', $id)->delete();
                foreach ($data['family'] ?? [] as $index => $member) {
                    $member = Arr::only($member, array_column(config('vawc.family_fields'), 'name'));
                    if (blank($member['name'] ?? null)) {
                        continue;
                    }
                    DB::table('vawc_family_members')->insert(array_merge($member, [
                        'vawc_intake_id' => $id, 'position' => $index + 1, 'created_at' => $now, 'updated_at' => $now,
                    ]));
                }
            }, attempts: 3);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($paths);
            throw $exception;
        }
        $redirect = redirect()->route($isAdminIntake ? 'admin.caseAssignment' : 'social-worker.cases.index')
            ->with('success', $case !== null ? 'Case updated successfully.' : 'Case created successfully.');

        return $issuedCredentials ? $redirect->with('client_credentials', $issuedCredentials) : $redirect;
    }

    private function fieldRules(array $field): array
    {
        $type = $field['type'];
        $rules = [$field['required'] ? 'required' : 'nullable'];
        if ($type === 'checkbox') {
            return ['sometimes', 'boolean'];
        }
        if ($type === 'file') {
            return ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'];
        }
        if ($type === 'date') {
            return array_merge($rules, ['date_format:Y-m-d']);
        }
        if ($type === 'age') {
            return array_merge($rules, ['integer', 'min:0', 'max:130']);
        }
        if ($type === 'money') {
            return array_merge($rules, ['numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2']);
        }
        if (str_starts_with($type, 'select:')) {
            $values = array_map(fn ($option) => explode('=', $option, 2)[0], explode('|', substr($type, 7)));

            return array_merge($rules, [Rule::in($values)]);
        }
        $max = $type === 'textarea' ? 50000 : (in_array($type, ['short', 'tel']) ? 50 : ($field['name'] === 'case_number' ? 100 : 255));
        if (in_array($field['name'], ['victim.gender', 'victim.civil_status', 'perpetrator.civil_status'], true)) {
            $max = 100;
        }

        return array_merge($rules, ['string', "max:$max"]);
    }
}
