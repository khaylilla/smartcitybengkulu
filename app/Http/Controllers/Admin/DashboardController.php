<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dimensi;
use App\Models\Layanan;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ActivityLog;
use App\Models\UserActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Date range filtering (from query params)
        $startParam = request('start_date');
        $endParam = request('end_date');

        if ($startParam && $endParam) {
            try {
                $start = Carbon::parse($startParam)->startOfDay();
                $end = Carbon::parse($endParam)->endOfDay();
            } catch (\Exception $e) {
                $start = Carbon::today()->startOfDay();
                $end = Carbon::today()->endOfDay();
            }
        } else {
            $start = Carbon::today()->startOfDay();
            $end = Carbon::today()->endOfDay();
        }

        // base query filtered by date range
        $baseQuery = UserActivityLog::query()->whereBetween('created_at', [$start, $end]);
        
        $dimensiCount = Dimensi::count();
        $layananCount = Layanan::count();
        $beritaCount = Berita::count();
        $galeriCount = Galeri::count();

        $totalViewsBerita = Berita::sum('views');
        $totalViewsLayanan = Layanan::sum('views');

        $trendingBerita = Berita::orderBy('views', 'desc')->limit(5)->get();
        $popularLayanan = Layanan::orderBy('views', 'desc')->limit(2)->get();

        $viewsBeritaChart = Berita::selectRaw('DATE(created_at) as date, SUM(views) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        $viewsLayananChart = Layanan::selectRaw('DATE(created_at) as date, SUM(views) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        $layananPerDimensi = Dimensi::withCount('layanans')->get();

        // Most recent activity log for dashboard (show single latest entry)
        $recentLog = ActivityLog::latest()->first();

        // --- User activity based stats (from user_activity_logs) ---
        
        // compute stats from filtered base query
        $activeUsersToday = (clone $baseQuery)
            ->whereNotNull('user_id')
            ->distinct()
            ->count('user_id');

        $totalVisitors = (clone $baseQuery)
            ->whereNotNull('user_id')
            ->distinct()
            ->count('user_id');

        $totalPageViews = (clone $baseQuery)->count();

        // top page(s)
        $topPage = (clone $baseQuery)
            ->select('url', DB::raw('count(*) as cnt'))
            ->groupBy('url')
            ->orderByDesc('cnt')
            ->limit(1)
            ->value('url');
        $topPage = $topPage ?: '-';

        // hourly activity (0..23) across selected range
        $hourlyRaw = (clone $baseQuery)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as cnt')
            ->groupByRaw('HOUR(created_at)')
            ->pluck('cnt', 'hour')
            ->toArray();

        $hourlyActivity = [];
        for ($h = 0; $h < 24; $h++) {
            $hourlyActivity[] = isset($hourlyRaw[$h]) ? (int)$hourlyRaw[$h] : 0;
        }

        // daily activity for last 7 days (including today)
        $dailyStart = Carbon::today()->subDays(6)->startOfDay();
        $dailyEnd = Carbon::today()->endOfDay();

        $dailyRaw = (clone $baseQuery)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as cnt')
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->pluck('cnt', 'date')
            ->toArray();

        $dailyActivity = [];
        $dailyLabels = [];
        for ($d = 0; $d < 7; $d++) {
            $dayCarbon = Carbon::today()->subDays(6 - $d);
            $day = $dayCarbon->toDateString();
            $dailyActivity[] = isset($dailyRaw[$day]) ? (int)$dailyRaw[$day] : 0;
            $dailyLabels[] = $dayCarbon->translatedFormat('D');
        }

        // Ensure defaults if variables somehow null
        if (empty($hourlyActivity) || !is_array($hourlyActivity)) {
            $hourlyActivity = array_fill(0, 24, 0);
        }

        if (empty($dailyActivity) || !is_array($dailyActivity)) {
            $dailyActivity = array_fill(0, 7, 0);
        }

        if (empty($dailyLabels) || !is_array($dailyLabels)) {
            $dailyLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        }

        return view('admin.dashboard', compact(
            'dimensiCount',
            'layananCount',
            'beritaCount',
            'galeriCount',
            'totalViewsBerita',
            'totalViewsLayanan',
            'trendingBerita',
            'popularLayanan',
            'viewsBeritaChart',
            'viewsLayananChart',
            'layananPerDimensi',
            'recentLog',
            'activeUsersToday',
            'totalVisitors',
            'totalPageViews',
            'topPage',
            'hourlyActivity',
            'dailyActivity',
            'dailyLabels'
        ));
    }
}