<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CoinTransactionResource;
use App\Http\Resources\RewardRedemptionResource;
use App\Http\Resources\RewardResource;
use App\Models\Reward;
use App\Services\CoinService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    use ApiResponse;

    public function index(Request $request, CoinService $coinService): JsonResponse
    {
        $user = $request->user();

        $rewards = Reward::query()
            ->where('is_active', true)
            ->orderBy('cost')
            ->get();

        $summary = $coinService->summary($user);

        return $this->success(
            [
                'balance' => $summary['balance'],
                'total_earned' => $summary['total_earned'],
                'total_spent' => $summary['total_spent'],
                'rewards' => RewardResource::collection($rewards)->resolve(),
                'recent_redemptions' => RewardRedemptionResource::collection(
                    $user->redemptions()->with('reward')->latest()->limit(5)->get()
                )->resolve(),
            ],
            'Katalog hadiah berhasil diambil.'
        );
    }

    public function redeem(Request $request, int $id, CoinService $coinService): JsonResponse
    {
        $reward = Reward::findOrFail($id);
        $redemption = $coinService->redeem($request->user(), $reward);
        $redemption->load('reward');

        return $this->success(
            [
                'balance' => (int) $request->user()->fresh()->coins,
                'redemption' => (new RewardRedemptionResource($redemption))->resolve(),
            ],
            'Penukaran hadiah berhasil.',
            201
        );
    }

    public function redemptions(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 15)));

        $redemptions = $request->user()
            ->redemptions()
            ->with('reward')
            ->latest()
            ->paginate($perPage);

        return $this->success(
            RewardRedemptionResource::collection($redemptions)->resolve(),
            'Riwayat penukaran berhasil diambil.',
            200,
            [
                'current_page' => $redemptions->currentPage(),
                'per_page' => $redemptions->perPage(),
                'total' => $redemptions->total(),
                'last_page' => $redemptions->lastPage(),
                'balance' => (int) $request->user()->coins,
            ]
        );
    }

    public function transactions(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 15)));

        $transactions = $request->user()
            ->coinTransactions()
            ->latest()
            ->paginate($perPage);

        return $this->success(
            CoinTransactionResource::collection($transactions)->resolve(),
            'Riwayat koin berhasil diambil.',
            200,
            [
                'current_page' => $transactions->currentPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
                'last_page' => $transactions->lastPage(),
                'balance' => (int) $request->user()->coins,
            ]
        );
    }
}
