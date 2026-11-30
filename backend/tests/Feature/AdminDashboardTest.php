<?php

namespace Tests\Feature;

use App\Models\ProcessingGuide;
use App\Models\ProcessingMethod;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Status ML Service');
    }

    public function test_admin_can_login_with_session(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-login@example.test',
            'password' => 'password123',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => 'admin-login@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_user_cannot_login_to_admin_panel(): void
    {
        User::factory()->create([
            'email' => 'not-admin@example.test',
            'password' => 'password123',
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => 'not-admin@example.test',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_create_waste_category_with_generated_slug(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.waste-categories.store'), [
            'name' => 'Sampah Elektronik',
            'slug' => '',
            'type' => 'dry',
            'description' => 'Sampah perangkat elektronik bekas.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.waste-categories.index'));

        $this->assertDatabaseHas('waste_categories', [
            'name' => 'Sampah Elektronik',
            'slug' => 'sampah-elektronik',
            'type' => 'dry',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_processing_guide(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $method = ProcessingMethod::create([
            'name' => 'Kompos Padat',
            'slug' => 'kompos-padat',
            'type' => 'fertilizer',
            'description' => 'Pengomposan sampah organik.',
        ]);

        $this->actingAs($admin)->post(route('admin.processing-guides.store'), [
            'processing_method_id' => $method->id,
            'title' => 'Panduan Kompos Rumahan',
            'description' => 'Langkah membuat kompos di rumah.',
            'steps' => "Siapkan wadah\nCampur bahan organik\nAduk setiap 3 hari",
            'safety_notes' => "Gunakan sarung tangan",
            'estimated_duration' => '6 minggu',
            'is_published' => '1',
        ])->assertRedirect(route('admin.processing-guides.index'));

        $guide = ProcessingGuide::where('title', 'Panduan Kompos Rumahan')->firstOrFail();
        $this->assertSame(['Siapkan wadah', 'Campur bahan organik', 'Aduk setiap 3 hari'], $guide->steps);
        $this->assertTrue($guide->is_published);
    }

    public function test_admin_can_monitor_scans(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $scan = \App\Models\WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/monitor.jpg',
            'waste_name' => 'Kertas HVS',
            'analysis_status' => 'failed',
            'analysis_mode' => 'production',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.scans.show', $scan))
            ->assertOk()
            ->assertSee('Kertas HVS')
            ->assertSee('failed');
    }
}
