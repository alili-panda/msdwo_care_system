<?php

namespace App\Http\Controllers\socialWorker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class referralManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $worker = $request->user();
        abort_unless($worker?->role === 'social_worker', 403);

        $cases = DB::table('vawc_intakes')->whereRaw('COALESCE(assigned_worker_id, created_by) = ?', [$worker->id])
            ->where('status', 'referred')->orderByDesc('id')
            ->paginate(15, ['id', 'case_number', 'referred_admitted_date', 'referring_party']);

        return response()->view('social-worker.referralManagement', compact('cases'))
            ->header('Cache-Control', 'no-store, private');
    }
}
