<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    // Dashboard Analitik Operasional (PBI-14, KF-14), khusus admin.
    public function index(Request $request): View
    {
        // Periode di luar 7/30/90 otomatis dianggap 30 hari oleh service.
        $analytics = new AnalyticsService($request->integer('period', 30));

        return view('admin.analytics.index', [
            'days' => $analytics->days(),
            'periods' => AnalyticsService::PERIODS,
            'summary' => $analytics->summary(),
            'trend' => $analytics->dailyTrend(),
            'statuses' => $analytics->statusDistribution(),
            'waterLevels' => $analytics->waterLevels(),
            'locations' => $analytics->topLocations(),
            'parking' => $analytics->parking(),
        ]);
    }
}
