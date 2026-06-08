<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }

        $logs = $query->paginate(30);

        return view('activity-logs.index', compact('logs'));
    }

    public function clear()
    {
        ActivityLog::truncate();

        ActivityLog::log('Cleared all activity logs', 'System');

        return redirect()->route('activity-logs.index')->with('success', 'All activity logs cleared successfully.');
    }
}
