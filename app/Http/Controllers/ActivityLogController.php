<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $logs = ActivityLog::where('user_id', Auth::id())->latest()->take(50)->get();
        } else {
            // when no auth (manual verification), show recent logs overall
            $logs = ActivityLog::latest()->take(50)->get();
        }
        $lastLogin = $logs->first();

        return view('admin.activitylog', [
            'logs' => $logs,
            'lastLogin' => $lastLogin,
            'currentIp' => $lastLogin->ip_address ?? '-',
            'lastLoginTime' => $lastLogin ? $lastLogin->created_at->format('d F Y H:i') : '-',
            'lastDevice' => $lastLogin->os ?? '-',
        ]);
    }
}
