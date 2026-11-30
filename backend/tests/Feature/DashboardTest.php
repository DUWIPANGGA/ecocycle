<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteScan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->getJson('/api/v1/dashboard/summary')->assertUnauthorized();
        $this->getJson('/api/v1/dashboard/statistics')->assertUnauthorized();
    }

    public function test_summary_returns_personal_counts_only(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->scan($user, 'wet', 'fertilizer');
        $this->scan($user, 'wet', 'animal_feed');
        $this->scan($user, 'dry', 'recycling');
        $this->scan($other, 'wet', 'fertilizer');
        $this->scan($other, 'dry', 'recycling');

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/dashboard/summary')
            ->assertOk()
            ->assertJsonPath('data.total_scans', 3)
            ->assertJsonPath('data.total_wet_waste', 2)
            ->assertJsonPath('data.total_dry_waste', 1)
            ->assertJsonPath('data.total_fertilizer_potential', 1)
            ->assertJsonPath('data.total_animal_feed_potential', 1)
            ->assertJsonPath('data.total_recycling_potential', 1)
            ->assertJsonCount(3, 'data.recent_scans');
    }

    public function test_statistics_returns_expected_groupings(): void
    {
        $user = User::factory()->create();

        $this->scan($user, 'wet', 'fertilizer');
        $this->scan($user, 'dry', 'recycling');

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/dashboard/statistics')->assertOk();

        $response->assertJsonStructure([
            'data' => [
                'daily' => [['date', 'total', 'wet', 'dry']],
                'weekly' => [['start_date', 'end_date', 'total']],
                'monthly' => [['month', 'total']],
                'by_category',
                'by_recommendation',
            ],
        ]);

        $this->assertCount(7, $response->json('data.daily'));
        $this->assertCount(8, $response->json('data.weekly'));
        $this->assertCount(6, $response->json('data.monthly'));
    }

    private function scan(User $user, string $wasteType, string $recommendation): WasteScan
    {
        return WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/'.$user->id.'-'.uniqid().'.jpg',
            'waste_name' => 'Contoh Sampah',
            'waste_category' => $wasteType === 'wet' ? 'Organik Basah' : 'Anorganik Kering',
            'waste_type' => $wasteType,
            'recommendation_type' => $recommendation,
            'analysis_status' => 'completed',
            'analysis_mode' => 'production',
        ]);
    }
}
