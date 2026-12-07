<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class caseAssignmentController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $cases = DB::table('vawc_intakes as i')
            ->leftJoin('vawc_victim_survivors as v', 'v.vawc_intake_id', '=', 'i.id')
            ->leftJoin('users as worker', fn ($join) => $join
                ->on('worker.id', '=', DB::raw('COALESCE(i.assigned_worker_id, i.created_by)'))
                ->where('worker.role', 'social_worker'));
        $caseOptions = (clone $cases)->orderBy('i.case_number')
            ->get(['i.id', 'i.case_number', 'v.given_name', 'v.last_name', 'worker.id as worker_id', 'worker.name as worker_name']);
        $workerCaseCounts = $caseOptions->whereNotNull('worker_id')->countBy('worker_id');
        $assignedCount = $workerCaseCounts->sum();
        $workers = DB::table('users')->where('role', 'social_worker')->orderBy('name')->get(['id', 'name']);
        $search = $request->string('search')->trim()->limit(100, '')->toString();
        $status = $request->string('status')->toString();
        $assignments = $cases
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('i.case_number', '%'.$search.'%')
                ->orWhereLike('worker.name', '%'.$search.'%')))
            ->when($status === 'Assigned', fn ($query) => $query->whereNotNull('worker.id'))
            ->when($status === 'Unassigned', fn ($query) => $query->whereNull('worker.id'))
            ->orderByDesc('i.id')
            ->paginate(15, ['i.case_number', 'worker.id as worker_id', 'worker.name as worker_name',
                'v.given_name', 'v.last_name', 'i.physical_violence', 'i.psychological_violence', 'i.economic_abuse',
                'i.sexual_abuse', 'i.sexual_exploitation',
                DB::raw('COALESCE(i.assignment_date, DATE(i.created_at)) as assignment_date')])
            ->withQueryString();
        $categories = collect(config('vawc.sections.Categories and action required'))
            ->whereIn('name', ['physical_violence', 'psychological_violence', 'economic_abuse', 'sexual_abuse', 'sexual_exploitation'])
            ->pluck('label', 'name');

        $credentials = $request->session()->pull('client_credentials');
        if ($credentials) {
            $credentials['password'] = Crypt::decryptString($credentials['password']);
        }

        return response()->view('admin.caseAssignment', compact(
            'caseOptions', 'workers', 'workerCaseCounts', 'assignedCount', 'assignments', 'categories', 'search', 'status', 'credentials',
        ))->header('Cache-Control', 'no-store, private');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $data = $request->validate([
            'case_id' => ['required', 'integer', Rule::exists('vawc_intakes', 'id')],
            'social_worker_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'social_worker')],
            'assignment_date' => ['required', 'date_format:Y-m-d'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($data): void {
            $case = DB::table('vawc_intakes')->where('id', $data['case_id'])->lockForUpdate()->firstOrFail();
            $worker = DB::table('users')->where('id', $data['social_worker_id'])->lockForUpdate()->first();
            if ($worker?->role !== 'social_worker') {
                throw ValidationException::withMessages(['social_worker_id' => 'Select a valid social worker.']);
            }

            DB::table('vawc_intakes')->where('id', $case->id)->update([
                'assigned_worker_id' => $worker->id,
                'assignment_date' => $data['assignment_date'],
                'assignment_notes' => $data['notes'] ?? null,
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.caseAssignment')->with('success', 'Case assignment saved.');
    }
}
