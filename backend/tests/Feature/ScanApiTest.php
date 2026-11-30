<?php

namespace Tests\Feature;

use App\Jobs\AnalyzeWasteJob;
use App\Models\User;
use App\Models\WasteScan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ScanApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_scan_endpoints_require_authentication(): void
    {
        $this->getJson('/api/v1/scans')->assertUnauthorized();
        $this->postJson('/api/v1/scans')->assertUnauthorized();
    }

    public function test_user_can_upload_scan_and_job_is_dispatched(): void
    {
        Storage::fake('local');
        Queue::fake();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->withHeader('Accept', 'application/json')->post('/api/v1/scans', [
            'image' => UploadedFile::fake()->image('waste.jpg', 320, 240),
        ]);

        $response->assertStatus(202)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.analysis_status', 'pending')
            ->assertJsonPath('data.user_id', $user->id);

        $scan = WasteScan::firstOrFail();
        $this->assertSame($user->id, $scan->user_id);
        $this->assertTrue(Storage::disk('local')->exists($scan->image_path));
        Queue::assertPushed(AnalyzeWasteJob::class, fn ($job) => $job->scanId === $scan->id);
        $this->assertDatabaseHas('user_activities', [
            'user_id' => $user->id,
            'activity_type' => 'scan_uploaded',
        ]);
    }

    public function test_scan_upload_rejects_invalid_file(): void
    {
        Storage::fake('local');
        Queue::fake();

        Sanctum::actingAs(User::factory()->create());

        $this->withHeader('Accept', 'application/json')->post('/api/v1/scans', [
            'image' => UploadedFile::fake()->create('document.pdf', 20, 'application/pdf'),
        ])->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['image']);

        $this->assertDatabaseCount('waste_scans', 0);
    }

    public function test_history_only_returns_current_users_scans(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/a.jpg',
            'waste_name' => 'Kulit Pisang',
            'analysis_status' => 'completed',
        ]);
        WasteScan::create([
            'user_id' => $other->id,
            'image_path' => 'waste-scans/b.jpg',
            'waste_name' => 'Botol Plastik',
            'analysis_status' => 'completed',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/scans')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.waste_name', 'Kulit Pisang')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_user_can_view_own_scan_but_not_other_users_scan(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $own = WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/own.jpg',
            'waste_name' => 'Kulit Pisang',
            'analysis_status' => 'completed',
        ]);

        $otherScan = WasteScan::create([
            'user_id' => $other->id,
            'image_path' => 'waste-scans/other.jpg',
            'analysis_status' => 'completed',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/scans/'.$own->id)
            ->assertOk()
            ->assertJsonPath('data.id', $own->id);

        $this->getJson('/api/v1/scans/'.$otherScan->id)->assertForbidden();
    }

    public function test_user_can_delete_own_scan_and_file_is_removed(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $scan = WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/delete-me.jpg',
            'analysis_status' => 'completed',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image-content');

        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/scans/'.$scan->id)->assertOk();

        $this->assertDatabaseMissing('waste_scans', ['id' => $scan->id]);
        $this->assertFalse(Storage::disk('local')->exists($scan->image_path));
    }

    public function test_user_cannot_delete_other_users_scan(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $scan = WasteScan::create([
            'user_id' => $other->id,
            'image_path' => 'waste-scans/other.jpg',
            'analysis_status' => 'completed',
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/scans/'.$scan->id)->assertForbidden();
        $this->assertDatabaseHas('waste_scans', ['id' => $scan->id]);
    }

    public function test_scan_image_is_only_accessible_by_owner(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $other = User::factory()->create();

        $scan = WasteScan::create([
            'user_id' => $user->id,
            'image_path' => 'waste-scans/image.jpg',
            'analysis_status' => 'completed',
        ]);
        Storage::disk('local')->put($scan->image_path, 'image-content');

        Sanctum::actingAs($user);
        $this->get('/api/v1/scans/'.$scan->id.'/image')->assertOk();

        Sanctum::actingAs($other);
        $this->get('/api/v1/scans/'.$scan->id.'/image')->assertForbidden();
    }
}
