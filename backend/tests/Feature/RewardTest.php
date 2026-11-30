<?php

namespace Tests\Feature;

use App\Models\CoinTransaction;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\User;
use App\Models\WasteScan;
use App\Services\ScanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RewardTest extends TestCase
{
    use RefreshDatabase;

    public function test_reward_endpoints_require_authentication(): void
    {
        $this->getJson('/api/v1/rewards')->assertUnauthorized();
        $this->postJson('/api/v1/rewards/1/redeem')->assertUnauthorized();
        $this->getJson('/api/v1/rewards/redemptions')->assertUnauthorized();
        $this->getJson('/api/v1/wallet/transactions')->assertUnauthorized();
    }

    public function test_catalog_returns_balance_and_rewards(): void
    {
        $user = User::factory()->create(['coins' => 120]);
        Reward::create([
            'name' => 'Kompos Premium',
            'description' => 'Pupuk kompos',
            'cost' => 100,
            'stock' => 5,
            'icon' => 'eco',
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/rewards')
            ->assertOk()
            ->assertJsonPath('data.balance', 120)
            ->assertJsonPath('data.total_earned', 0)
            ->assertJsonPath('data.rewards.0.name', 'Kompos Premium')
            ->assertJsonPath('data.rewards.0.can_afford', true)
            ->assertJsonPath('data.rewards.0.cost', 100);
    }

    public function test_user_can_redeem_reward_and_balance_is_deducted(): void
    {
        $user = User::factory()->create(['coins' => 150]);
        $reward = Reward::create([
            'name' => 'Eco Enzyme',
            'cost' => 100,
            'stock' => 2,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/rewards/'.$reward->id.'/redeem')
            ->assertStatus(201)
            ->assertJsonPath('data.balance', 50)
            ->assertJsonPath('data.redemption.status', 'completed')
            ->assertJsonPath('data.redemption.cost', 100);

        $this->assertSame(50, (int) $user->fresh()->coins);
        $this->assertSame(1, (int) $reward->fresh()->stock);
        $this->assertDatabaseHas('reward_redemptions', [
            'user_id' => $user->id,
            'reward_id' => $reward->id,
            'cost' => 100,
        ]);
        $this->assertDatabaseHas('coin_transactions', [
            'user_id' => $user->id,
            'type' => CoinTransaction::TYPE_REDEMPTION,
            'amount' => -100,
            'balance_after' => 50,
        ]);
    }

    public function test_redeem_fails_when_balance_is_insufficient(): void
    {
        $user = User::factory()->create(['coins' => 10]);
        $reward = Reward::create([
            'name' => 'Mahal',
            'cost' => 100,
            'stock' => 5,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/rewards/'.$reward->id.'/redeem')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['coins']);

        $this->assertSame(10, (int) $user->fresh()->coins);
        $this->assertDatabaseCount('reward_redemptions', 0);
    }

    public function test_redeem_fails_when_stock_is_empty(): void
    {
        $user = User::factory()->create(['coins' => 500]);
        $reward = Reward::create([
            'name' => 'Habis',
            'cost' => 100,
            'stock' => 0,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/rewards/'.$reward->id.'/redeem')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reward']);

        $this->assertSame(500, (int) $user->fresh()->coins);
    }

    public function test_completed_scan_awards_coins_only_once(): void
    {
        $user = User::factory()->create(['coins' => 0]);
        $scan = WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/reward.jpg',
            'analysis_status' => 'processing',
        ]);

        $analysis = [
            'mode' => 'production',
            'status' => 'completed',
            'waste_name' => 'Sampah Organik',
            'waste_category' => 'Sampah Organik Basah',
            'waste_type' => 'wet',
            'recommendation_type' => 'animal_feed',
            'confidence' => 0.88,
            'destination' => 'pakan_maggot',
            'destination_label' => 'Pakan Magot (BSF)',
            'destination_description' => 'Cocok untuk magot.',
            'predicted_class' => 'Organic',
            'class_probabilities' => ['Organic' => 0.88],
            'fuzzy' => ['decision' => 'pakan_maggot'],
            'processing' => ['recommendation' => 'animal_feed'],
        ];

        app(ScanService::class)->applyAnalysis($scan, $analysis);
        app(ScanService::class)->applyAnalysis($scan->fresh(), $analysis);

        $this->assertSame(10, (int) $user->fresh()->coins);
        $this->assertDatabaseCount('coin_transactions', 1);
        $this->assertDatabaseHas('coin_transactions', [
            'user_id' => $user->id,
            'type' => CoinTransaction::TYPE_SCAN_REWARD,
            'amount' => 10,
        ]);

        $scan->refresh();
        $this->assertSame('completed', $scan->analysis_status);
        $this->assertSame('pakan_maggot', $scan->analysis_result['destination']);
        $this->assertSame('Pakan Magot (BSF)', $scan->analysis_result['destination_label']);
    }
}
