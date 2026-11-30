<?php

namespace App\Services;

use App\Models\User;
use App\Models\WasteScan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function summary(User $user): array
    {
        $scans = $user->scans();

        return [
            'coins' => (int) $user->coins,
            'total_coins_earned' => (int) $user->coinTransactions()->where('amount', '>', 0)->sum('amount'),
            'total_coins_spent' => (int) abs($user->coinTransactions()->where('amount', '<', 0)->sum('amount')),
            'total_scans' => (clone $scans)->count(),
            'total_wet_waste' => (clone $scans)->where('waste_type', 'wet')->count(),
            'total_dry_waste' => (clone $scans)->where('waste_type', 'dry')->count(),
            'total_fertilizer_potential' => (clone $scans)->where('recommendation_type', 'fertilizer')->count(),
            'total_animal_feed_potential' => (clone $scans)->where('recommendation_type', 'animal_feed')->count(),
            'total_recycling_potential' => (clone $scans)->where('recommendation_type', 'recycling')->count(),
            'pending_analyses' => (clone $scans)->whereIn('analysis_status', ['pending', 'processing'])->count(),
            'failed_analyses' => (clone $scans)->where('analysis_status', 'failed')->count(),
            'recent_scans' => (clone $scans)->latest()->limit(5)->get(),
        ];
    }

    public function statistics(User $user): array
    {
        $dailyStart = now()->subDays(6)->startOfDay();
        $dailyScans = $user->scans()
            ->where('created_at', '>=', $dailyStart)
            ->get(['created_at', 'waste_type']);

        $daily = collect(range(6, 0))->map(function (int $daysAgo) use ($dailyScans) {
            $date = now()->subDays($daysAgo)->toDateString();
            $dayScans = $dailyScans->filter(fn ($scan) => $scan->created_at->toDateString() === $date);

            return [
                'date' => $date,
                'total' => $dayScans->count(),
                'wet' => $dayScans->where('waste_type', 'wet')->count(),
                'dry' => $dayScans->where('waste_type', 'dry')->count(),
            ];
        })->values();

        $weeklyStart = now()->subWeeks(7)->startOfWeek();
        $weeklyScans = $user->scans()
            ->where('created_at', '>=', $weeklyStart)
            ->get(['created_at']);

        $weekly = collect(range(7, 0))->map(function (int $weeksAgo) use ($weeklyScans) {
            $start = now()->subWeeks($weeksAgo)->startOfWeek();
            $end = (clone $start)->endOfWeek();

            return [
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'total' => $weeklyScans->filter(fn ($scan) => $scan->created_at->betweenIncluded($start, $end))->count(),
            ];
        })->values();

        $monthlyStart = now()->subMonths(5)->startOfMonth();
        $monthlyScans = $user->scans()
            ->where('created_at', '>=', $monthlyStart)
            ->get(['created_at']);

        $monthly = collect(range(5, 0))->map(function (int $monthsAgo) use ($monthlyScans) {
            $start = now()->subMonths($monthsAgo)->startOfMonth();
            $end = (clone $start)->endOfMonth();

            return [
                'month' => $start->format('Y-m'),
                'total' => $monthlyScans->filter(fn ($scan) => $scan->created_at->betweenIncluded($start, $end))->count(),
            ];
        })->values();

        $byCategory = $user->scans()
            ->selectRaw('COALESCE(waste_category, ?) as category, COUNT(*) as total', ['Tidak diketahui'])
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $byRecommendation = $user->scans()
            ->selectRaw('COALESCE(recommendation_type, ?) as recommendation_type, COUNT(*) as total', ['unknown'])
            ->groupBy('recommendation_type')
            ->orderByDesc('total')
            ->get();

        return [
            'daily' => $daily,
            'weekly' => $weekly,
            'monthly' => $monthly,
            'by_category' => $byCategory,
            'by_recommendation' => $byRecommendation,
        ];
    }

    public function mlStatus(): array
    {
        $lastScan = WasteScan::latest('updated_at')->first();

        return [
            'last_analysis_at' => $lastScan?->updated_at?->toIso8601String(),
            'pending' => WasteScan::where('analysis_status', 'pending')->count(),
            'processing' => WasteScan::where('analysis_status', 'processing')->count(),
            'completed' => WasteScan::where('analysis_status', 'completed')->count(),
            'failed' => WasteScan::where('analysis_status', 'failed')->count(),
            'simulation' => WasteScan::where('analysis_mode', 'simulation')->count(),
            'production' => WasteScan::where('analysis_mode', 'production')->count(),
        ];
    }
}
