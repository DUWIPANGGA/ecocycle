<?php

namespace App\Jobs;

use App\Exceptions\MlAnalysisFailedException;
use App\Exceptions\MlServiceUnavailableException;
use App\Models\WasteScan;
use App\Services\MLServiceClient;
use App\Services\ScanService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AnalyzeWasteJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public int $timeout = 60;

    public function __construct(public int $scanId)
    {
    }

    public function handle(MLServiceClient $mlService, ScanService $scanService): void
    {
        $scan = WasteScan::find($this->scanId);

        if (! $scan || $scan->analysis_status === WasteScan::STATUS_COMPLETED) {
            return;
        }

        $scanService->markProcessing($scan);

        $disk = (string) config('services.ecocycle.scan_disk', 'local');
        $absolutePath = Storage::disk($disk)->path($scan->image_path);

        try {
            $analysis = $mlService->analyze($absolutePath, [
                'scan_id' => $scan->id,
                'user_id' => $scan->user_id,
                'filename' => basename($scan->image_path),
            ]);
        } catch (MlAnalysisFailedException $exception) {
            $scanService->markFailed($scan, $exception->getMessage());

            return;
        } catch (MlServiceUnavailableException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            throw $exception;
        }

        $scanService->applyAnalysis($scan, $analysis);
    }

    public function failed(?Throwable $exception): void
    {
        $scan = WasteScan::find($this->scanId);

        if (! $scan) {
            return;
        }

        app(ScanService::class)->markFailed(
            $scan,
            'ML Service gagal menganalisis gambar setelah beberapa kali percobaan.',
            ['exception' => $exception?->getMessage()]
        );
    }
}
