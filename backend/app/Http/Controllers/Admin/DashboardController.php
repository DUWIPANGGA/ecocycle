<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessingGuide;
use App\Models\ProcessingMethod;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteScan;
use App\Models\WasteType;
use App\Services\DashboardService;
use App\Services\MLServiceClient;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(DashboardService $dashboardService, MLServiceClient $mlService): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'categories' => WasteCategory::count(),
                'types' => WasteType::count(),
                'methods' => ProcessingMethod::count(),
                'guides' => ProcessingGuide::count(),
                'scans' => WasteScan::count(),
                'failed_scans' => WasteScan::where('analysis_status', 'failed')->count(),
                'pending_scans' => WasteScan::whereIn('analysis_status', ['pending', 'processing'])->count(),
            ],
            'mlStatus' => $dashboardService->mlStatus(),
            'mlHealth' => $mlService->health(),
            'recentScans' => WasteScan::with('user')->latest()->limit(10)->get(),
            'failedScans' => WasteScan::with('user')->where('analysis_status', 'failed')->latest()->limit(5)->get(),
        ]);
    }
}
