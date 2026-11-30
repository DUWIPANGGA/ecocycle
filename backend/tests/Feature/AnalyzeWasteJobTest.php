<?php

namespace Tests\Feature;

use App\Jobs\AnalyzeWasteJob;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteScan;
use App\Models\WasteType;
use App\Services\MLServiceClient;
use App\Services\ScanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnalyzeWasteJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.ml.base_url' => 'http://ml.test',
            'services.ecocycle.scan_disk' => 'local',
        ]);

        Storage::fake('local');
    }

    public function test_job_applies_production_analysis_result(): void
    {
        $category = WasteCategory::create([
            'name' => 'Sampah Organik Basah',
            'slug' => 'sampah-organik-basah',
            'type' => 'wet',
            'is_active' => true,
        ]);
        $type = WasteType::create([
            'waste_category_id' => $category->id,
            'name' => 'Kulit Pisang',
            'slug' => 'kulit-pisang',
        ]);

        $scan = $this->createScanWithFile();
        $this->fakeAnalyzeResponse([
            'success' => true,
            'status' => 'completed',
            'analysis_mode' => 'production',
            'waste_name' => 'Kulit Pisang',
            'waste_slug' => 'kulit-pisang',
            'waste_category' => 'Sampah Organik Basah',
            'waste_type' => 'wet',
            'recommendation_type' => 'fertilizer',
            'confidence' => 0.93,
        ]);

        $this->runJob($scan);

        $scan->refresh();
        $this->assertSame('completed', $scan->analysis_status);
        $this->assertSame('production', $scan->analysis_mode);
        $this->assertSame($type->id, $scan->waste_type_id);
        $this->assertSame('Kulit Pisang', $scan->waste_name);
        $this->assertSame('wet', $scan->waste_type);
        $this->assertSame('fertilizer', $scan->recommendation_type);
        $this->assertEqualsWithDelta(0.93, (float) $scan->confidence, 0.0001);
        $this->assertFalse($scan->analysis_result['simulated']);
    }

    public function test_simulation_result_is_flagged_as_simulation(): void
    {
        $scan = $this->createScanWithFile();
        $this->fakeAnalyzeResponse([
            'success' => true,
            'status' => 'completed',
            'analysis_mode' => 'simulation',
            'waste_name' => 'Kulit Pisang',
            'waste_type' => 'wet',
            'recommendation_type' => 'fertilizer',
            'confidence' => 0.55,
        ]);

        $this->runJob($scan);

        $scan->refresh();
        $this->assertSame('completed', $scan->analysis_status);
        $this->assertSame('simulation', $scan->analysis_mode);
        $this->assertTrue($scan->analysis_result['simulated']);
        $this->assertTrue($scan->analysis_result['raw']['analysis_mode'] === 'simulation');
    }

    public function test_model_not_deployed_marks_scan_as_failed(): void
    {
        $scan = $this->createScanWithFile();
        $this->fakeAnalyzeResponse([
            'success' => false,
            'status' => 'model_not_deployed',
            'model_deployed' => false,
            'message' => 'Model not deployed',
        ]);

        $this->runJob($scan);

        $scan->refresh();
        $this->assertSame('failed', $scan->analysis_status);
        $this->assertSame('Model ML belum dideploy pada ML Service.', $scan->analysis_result['error']);
    }

    public function test_ml_error_response_marks_scan_as_failed(): void
    {
        $scan = $this->createScanWithFile();
        Http::fake(['*' => Http::response(['detail' => 'Internal analysis error'], 500)]);

        $this->runJob($scan);

        $scan->refresh();
        $this->assertSame('failed', $scan->analysis_status);
        $this->assertStringContainsString('Internal analysis error', $scan->analysis_result['error']);
    }

    private function createScanWithFile(): WasteScan
    {
        $scan = WasteScan::create([
            'user_id' => User::factory()->create()->id,
            'image_path' => 'waste-scans/test.jpg',
            'analysis_status' => 'pending',
            'scanned_at' => now(),
        ]);

        Storage::disk('local')->put($scan->image_path, 'fake-image-bytes');
        $this->assertTrue(Storage::disk('local')->exists($scan->image_path));

        return $scan;
    }

    private function fakeAnalyzeResponse(array $payload): void
    {
        Http::fake(['*' => Http::response($payload, 200)]);
    }

    private function runJob(WasteScan $scan): void
    {
        (new AnalyzeWasteJob($scan->id))->handle(
            app(MLServiceClient::class),
            app(ScanService::class)
        );
    }
}
