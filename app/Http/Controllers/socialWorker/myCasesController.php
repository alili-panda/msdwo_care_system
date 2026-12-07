<?php

namespace App\Http\Controllers\socialWorker;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class myCasesController extends Controller
{
    public function index(Request $request)
    {
        $cases = DB::table('vawc_intakes as i')
            ->leftJoin('vawc_victim_survivors as v', 'v.vawc_intake_id', '=', 'i.id')
            ->where('i.created_by', $request->user()->id)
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

    public function create()
    {
        return view('social-worker.cases.create');
    }

    private function ownedCase(Request $request, int $case)
    {
        return DB::table('vawc_intakes')->where('id', $case)
            ->where('created_by', $request->user()->id)->firstOrFail();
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

        return view('social-worker.cases.create', compact('caseValues', 'intake', 'clientDocuments'));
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

    public function store(Request $request)
    {
        return $this->persist($request);
    }

    private function persist(Request $request, ?int $case = null)
    {
        if (is_string($request->input('client_email'))) {
            $request->merge(['client_email' => strtolower(trim($request->input('client_email')))]);
        }
        $linkedUser = $case !== null ? $this->ownedCase($request, $case)->client_user_id : null;
        $rules = ['client_email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($linkedUser)], 'status' => ['required', Rule::in(['pending', 'in_progress', 'referred', 'resolved', 'closed'])], 'client_status_note' => ['nullable', 'string', 'max:5000'], 'family' => ['nullable', 'array', 'max:10'], 'family.*' => ['array']];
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
            DB::transaction(function () use ($data, $fields, $request, $case, &$issuedCredentials) {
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
                        ->where('created_by', $request->user()->id)->lockForUpdate()->firstOrFail();
                    $id = $existing->id;
                    DB::table('vawc_intakes')->where('id', $id)->update(array_merge($intake, ['updated_at' => $now]));
                } else {
                    $id = DB::table('vawc_intakes')->insertGetId(array_merge($intake, [
                        'created_by' => $request->user()->id, 'created_at' => $now, 'updated_at' => $now,
                    ]));
                }
                $email = strtolower(trim($data['client_email']));
                $name = trim(($data['victim']['given_name'] ?? '').' '.($data['victim']['last_name'] ?? ''));
                $clientId = $case !== null ? $existing->client_user_id : null;
                if ($clientId) {
                    $client = DB::table('users')->where('id', $clientId)->where('role', 'client')->lockForUpdate()->first();
                    abort_unless($client, 422, 'The linked account is not a client account.');
                    $changes = ['name' => $name, 'email' => $email, 'updated_at' => $now];
                    if ($client->email !== $email) {
                        $changes['email_verified_at'] = null;
                    }
                    DB::table('users')->where('id', $clientId)->update($changes);
                } else {
                    $password = Str::random(16);
                    $client = new User;
                    $client->forceFill([
                        'name' => $name, 'email' => $email, 'role' => 'client',
                        'password' => $password, 'must_change_password' => true,
                        'temporary_password_expires_at' => $now->copy()->addDays(7),
                    ])->save();
                    $clientId = $client->id;
                    $issuedCredentials = ['case_id' => $id, 'name' => $name, 'email' => $email,
                        'password' => Crypt::encryptString($password), 'expires' => $now->copy()->addDays(7)->toDateTimeString()];
                }
                DB::table('vawc_intakes')->where('id', $id)->update([
                    'client_user_id' => $clientId, 'status' => $data['status'],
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
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($paths);
            throw $exception;
        }
        $redirect = redirect()->route('social-worker.cases.index')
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
