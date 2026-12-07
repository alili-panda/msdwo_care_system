<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class caseMonitoringController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $statusLabels = [
            'pending' => 'Pending', 'in_progress' => 'In progress', 'referred' => 'Referred',
            'resolved' => 'Resolved', 'closed' => 'Closed',
        ];
        $search = $request->string('search')->trim()->limit(100, '')->toString();
        $status = $request->string('status')->toString();
        $cases = DB::table('vawc_intakes')
            ->when($search !== '', fn ($query) => $query->whereLike('case_number', '%'.$search.'%'))
            ->when(isset($statusLabels[$status]), fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(15, ['case_number', 'status', 'referred_admitted_date'])
            ->withQueryString();

        return response()->view('admin.caseMonitoring', compact('cases', 'search', 'status', 'statusLabels'))
            ->header('Cache-Control', 'no-store, private');
    }
}
