<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\WasteScanResource;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    public function summary(Request $request, DashboardService $dashboardService): JsonResponse
    {
        $summary = $dashboardService->summary($request->user());
        $summary['recent_scans'] = WasteScanResource::collection($summary['recent_scans'])->resolve();

        return $this->success($summary, 'Ringkasan dashboard berhasil diambil.', 200, [
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    public function statistics(Request $request, DashboardService $dashboardService): JsonResponse
    {
        return $this->success(
            $dashboardService->statistics($request->user()),
            'Statistik dashboard berhasil diambil.',
            200,
            ['generated_at' => now()->toIso8601String()]
        );
    }
}
