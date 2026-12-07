<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CaseStatusReportController extends Controller
{
    public function admin(Request $request): Response|RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        return $this->report($request, 'admin.reports');
    }

    public function socialWorker(Request $request): Response|RedirectResponse
    {
        $worker = $request->user();
        abort_unless($worker?->role === 'social_worker', 403);

        return $this->report($request, 'social-worker.reportManagement', $worker->id);
    }

    private function report(Request $request, string $view, ?int $workerId = null): Response|RedirectResponse
    {
        $statusLabels = [
            'pending' => 'Pending',
            'in_progress' => 'In progress',
            'referred' => 'Referred',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];

        $validator = Validator::make($request->query(), [
            'status' => ['nullable', Rule::in(array_keys($statusLabels))],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', Rule::when($request->filled('date_from'), 'after_or_equal:date_from')],
        ], [
            'date_to.after_or_equal' => 'The end date must be on or after the start date.',
        ]);

        if ($validator->fails()) {
            return redirect()->to($request->url())->withErrors($validator)
                ->withInput($request->only(['status', 'date_from', 'date_to']));
        }

        $filters = $validator->validated();
        $status = $filters['status'] ?? null;
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        $cases = DB::table('vawc_intakes')
            ->when($workerId !== null, fn ($query) => $query->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$workerId]))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($dateFrom, fn ($query) => $query->where('referred_admitted_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->where('referred_admitted_date', '<=', $dateTo))
            ->orderByDesc('referred_admitted_date')
            ->orderByDesc('id')
            ->get(['case_number', 'referred_admitted_date', 'status']);

        $caseCounts = $cases->countBy('status');

        return response()->view($view, compact('cases', 'caseCounts', 'statusLabels', 'status', 'dateFrom', 'dateTo'))
            ->header('Cache-Control', 'no-store, private');
    }
}
