<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Carbon\Carbon;

class AdminMonitoringController extends Controller
{
    public function index(Request $request)
    {
        // QUERY CANGGIH DENGAN FILTER
        $query = ActivityLog::with(['user.guru'])->latest();

        // 1. Fitur Search Nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('guru', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Fitur Filter Tipe Aktivitas
        if ($request->filled('type')) {
            if ($request->type == 'login') {
                $query->where('activity', 'like', '%Login%');
            } elseif ($request->type == 'logout') {
                $query->where('activity', 'like', '%Logout%');
            } elseif ($request->type == 'security') {
                $query->where('activity', 'like', '%Password%');
            }
        }

        $logs = $query->paginate(15)->withQueryString();

        // 3. Statistik Ringkas (Untuk Kartu Atas)
        $today = Carbon::today();
        $stats = [
            'total_today' => ActivityLog::whereDate('created_at', $today)->count(),
            'login_today' => ActivityLog::whereDate('created_at', $today)->where('activity', 'like', '%Login%')->count(),
            'security_alert' => ActivityLog::where('activity', 'like', '%Password%')->count(),
        ];

        return view('admin.monitoring_aktivitas', compact('logs', 'stats'));
    }
}