<?php

namespace App\Services;

use App\Models\CoinTransaction;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\User;
use App\Models\WasteScan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CoinService
{
    public const SCAN_REWARD_COINS = 10;

    public function awardForScan(WasteScan $scan): ?CoinTransaction
    {
        $user = $scan->user;

        if (! $user) {
            return null;
        }

        return DB::transaction(function () use ($user, $scan) {
            $alreadyRewarded = CoinTransaction::query()
                ->where('user_id', $user->id)
                ->where('type', CoinTransaction::TYPE_SCAN_REWARD)
                ->where('reference_type', 'waste_scan')
                ->where('reference_id', $scan->id)
                ->exists();

            if ($alreadyRewarded) {
                return null;
            }

            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $lockedUser->coins = (int) $lockedUser->coins + self::SCAN_REWARD_COINS;
            $lockedUser->save();

            return CoinTransaction::create([
                'user_id' => $lockedUser->id,
                'amount' => self::SCAN_REWARD_COINS,
                'type' => CoinTransaction::TYPE_SCAN_REWARD,
                'description' => 'Bonus koin dari analisis sampah #'.$scan->id,
                'reference_type' => 'waste_scan',
                'reference_id' => $scan->id,
                'balance_after' => $lockedUser->coins,
            ]);
        });
    }

    public function redeem(User $user, Reward $reward): RewardRedemption
    {
        return DB::transaction(function () use ($user, $reward) {
            $lockedReward = Reward::query()->whereKey($reward->id)->lockForUpdate()->first();

            if (! $lockedReward || ! $lockedReward->is_active) {
                throw ValidationException::withMessages([
                    'reward' => 'Hadiah ini tidak tersedia.',
                ]);
            }

            if ($lockedReward->stock !== null && $lockedReward->stock <= 0) {
                throw ValidationException::withMessages([
                    'reward' => 'Stok hadiah ini sudah habis.',
                ]);
            }

            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ((int) $lockedUser->coins < (int) $lockedReward->cost) {
                throw ValidationException::withMessages([
                    'coins' => 'Koin Anda tidak cukup untuk menukar hadiah ini.',
                ]);
            }

            $lockedUser->coins = (int) $lockedUser->coins - (int) $lockedReward->cost;
            $lockedUser->save();

            if ($lockedReward->stock !== null) {
                $lockedReward->stock = (int) $lockedReward->stock - 1;
                $lockedReward->save();
            }

            $redemption = RewardRedemption::create([
                'user_id' => $lockedUser->id,
                'reward_id' => $lockedReward->id,
                'cost' => $lockedReward->cost,
                'status' => RewardRedemption::STATUS_COMPLETED,
                'redeemed_at' => now(),
            ]);

            CoinTransaction::create([
                'user_id' => $lockedUser->id,
                'amount' => -1 * (int) $lockedReward->cost,
                'type' => CoinTransaction::TYPE_REDEMPTION,
                'description' => 'Penukaran hadiah: '.$lockedReward->name,
                'reference_type' => 'reward_redemption',
                'reference_id' => $redemption->id,
                'balance_after' => $lockedUser->coins,
            ]);

            return $redemption;
        });
    }

    public function summary(User $user): array
    {
        return [
            'balance' => (int) $user->coins,
            'total_earned' => (int) $user->coinTransactions()->where('amount', '>', 0)->sum('amount'),
            'total_spent' => (int) abs($user->coinTransactions()->where('amount', '<', 0)->sum('amount')),
        ];
    }
}
