<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $cases = DB::table('vawc_intakes');
        $caseCounts = (clone $cases)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $userCount = User::count();
        $recentCases = $cases->orderByDesc('id')->limit(5)->get(['id', 'case_number', 'status', 'referred_admitted_date']);

        return response()->view('admin.dashboard', compact('caseCounts', 'userCount', 'recentCases'))
            ->header('Cache-Control', 'no-store, private');
    }
}
