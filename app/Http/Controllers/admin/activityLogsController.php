<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class activityLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::latest();

        // Search activities
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                  ->orWhere('user_role', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $activities = $query->paginate(10)->withQueryString();

        $totalActivities = ActivityLog::count();

        $todayActivities = ActivityLog::whereDate(
            'created_at',
            today()
        )->count();

        return view('admin.activityLogs', compact(
            'activities',
            'totalActivities',
            'todayActivities'
        ));
    }
}
