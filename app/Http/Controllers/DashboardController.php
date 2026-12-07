<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $baseQuery = Report::query();

        if ($user->isKaryawan()) {
            $baseQuery->where('user_id', $user->id);
        }

        $totalReports = (clone $baseQuery)->count();
        $pendingReports = (clone $baseQuery)->whereIn('status', ['menunggu', 'diverifikasi', 'diproses'])->count();
        $completedReports = (clone $baseQuery)->where('status', 'selesai')->count();

        $delayedReports = (clone $baseQuery)
            ->with(['category', 'location', 'user'])
            ->whereIn('status', ['menunggu', 'diverifikasi', 'diproses'])
            ->where('created_at', '<=', now()->subDays(3))
            ->latest()
            ->take(5)
            ->get();

        $statusCounts = (clone $baseQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $priorityCounts = (clone $baseQuery)
            ->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $categoryStats = Category::withCount(['reports' => function ($q) use ($user) {
            if ($user->isKaryawan()) {
                $q->where('user_id', $user->id);
            }
        }])->get();

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('dashboard', compact(
            'totalReports',
            'pendingReports',
            'completedReports',
            'delayedReports',
            'statusCounts',
            'priorityCounts',
            'categoryStats',
            'categories',
            'locations'
        ));
    }
}
