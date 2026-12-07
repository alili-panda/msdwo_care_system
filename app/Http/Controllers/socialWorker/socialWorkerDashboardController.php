<?php

namespace App\Http\Controllers\socialWorker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class socialWorkerDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $worker = $request->user();
        abort_unless($worker?->role === 'social_worker', 403);

        $cases = DB::table('vawc_intakes')->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$worker->id]);
        $caseCounts = (clone $cases)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $recentCases = $cases->orderByDesc('id')->limit(5)->get(['id', 'case_number', 'status', 'referred_admitted_date']);

        return response()->view('social-worker.dashboard', compact('caseCounts', 'recentCases'))
            ->header('Cache-Control', 'no-store, private');
    }
}
