<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class referralController extends Controller
{
    private const STATUSES = [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'declined' => 'Declined',
    ];

    public function index(Request $request): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $statuses = self::STATUSES;
        $counts = DB::table('case_referrals')->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $search = $request->string('search')->trim()->limit(100, '')->toString();
        $status = $request->string('status')->toString();
        $referralId = preg_replace('/^REF-/i', '', $search);
        $referrals = DB::table('case_referrals as r')
            ->join('vawc_intakes as i', 'i.id', '=', 'r.vawc_intake_id')
            ->leftJoin('users as worker', fn ($join) => $join
                ->on('worker.id', '=', DB::raw('COALESCE(i.assigned_worker_id, i.created_by)'))
                ->where('worker.role', 'social_worker'))
            ->when(isset($statuses[$status]), fn ($query) => $query->where('r.status', $status))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('i.case_number', '%'.$search.'%')
                ->orWhereLike('r.receiving_agency', '%'.$search.'%')
                ->when(ctype_digit($referralId), fn ($query) => $query->orWhere('r.id', (int) $referralId))))
            ->orderByDesc('r.referral_date')->orderByDesc('r.id')
            ->paginate(15, ['r.id', 'r.receiving_agency', 'r.referral_date', 'r.status', 'i.case_number', 'worker.name as worker_name'])
            ->withQueryString();

        return response()->view('admin.referral', compact('statuses', 'counts', 'search', 'status', 'referrals'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function update(Request $request, int $referral): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $data = $request->validate(['referral_status' => ['required', Rule::in(array_keys(self::STATUSES))]]);
        $record = DB::table('case_referrals')->where('id', $referral)->firstOrFail();
        DB::table('case_referrals')->where('id', $record->id)
            ->update(['status' => $data['referral_status'], 'updated_at' => now()]);

        return back()->with('success', 'Referral status updated.');
    }
}
