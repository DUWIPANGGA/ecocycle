<?php

namespace App\Services;

use App\Events\ScanAnalysisCompleted;
use App\Jobs\AnalyzeWasteJob;
use App\Models\ProcessingMethod;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\WasteScan;
use App\Models\WasteType;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ScanService
{
    public function __construct(private CoinService $coinService)
    {
    }

    public function create(User $user, UploadedFile $image): WasteScan
    {
        $disk = (string) config('services.ecocycle.scan_disk', 'local');
        $path = $image->store('waste-scans/'.$user->id, $disk);

        $scan = DB::transaction(function () use ($user, $path) {
            $scan = WasteScan::create([
                'user_id' => $user->id,
                'image_path' => $path,
                'analysis_status' => WasteScan::STATUS_PENDING,
                'scanned_at' => now(),
            ]);

            $this->logActivity($user, 'scan_uploaded', 'Mengunggah foto sampah untuk dianalisis.', [
                'scan_id' => $scan->id,
            ]);

            return $scan;
        });

        AnalyzeWasteJob::dispatch($scan->id)->afterCommit();

        return $scan;
    }

    public function applyAnalysis(WasteScan $scan, array $analysis): void
    {
        $mode = $analysis['mode'] ?? null;

        if (($analysis['model_not_deployed'] ?? false) === true) {
            $this->markFailed($scan, 'Model ML belum dideploy pada ML Service.', $analysis);

            return;
        }

        $wasteType = $this->resolveWasteType($analysis);
        $wasteName = $analysis['waste_name'] ?? $wasteType?->name;
        $recommendation = $analysis['recommendation_type']
            ?? $this->recommendationFromRules($wasteType);

        if ($mode === WasteScan::MODE_PRODUCTION && $wasteName === null) {
            $this->markFailed($scan, 'ML Service tidak mengembalikan label sampah yang valid.', $analysis);

            return;
        }

        $scan->forceFill([
            'waste_type_id' => $wasteType?->id,
            'waste_name' => $wasteName,
            'waste_category' => $analysis['waste_category'] ?? $wasteType?->category?->name,
            'waste_type' => $analysis['waste_type'] ?? $wasteType?->category?->type,
            'recommendation_type' => $recommendation,
            'confidence' => $this->normalizeConfidence($analysis['confidence'] ?? null),
            'analysis_status' => WasteScan::STATUS_COMPLETED,
            'analysis_mode' => $mode,
            'analysis_result' => [
                'mode' => $mode,
                'status' => $analysis['status'] ?? null,
                'message' => $analysis['message'] ?? null,
                'model_not_deployed' => false,
                'simulated' => $mode === WasteScan::MODE_SIMULATION,
                'destination' => $analysis['destination'] ?? null,
                'destination_label' => $analysis['destination_label'] ?? null,
                'destination_description' => $analysis['destination_description'] ?? null,
                'predicted_class' => $analysis['predicted_class'] ?? null,
                'class_probabilities' => $analysis['class_probabilities'] ?? null,
                'fuzzy' => $analysis['fuzzy'] ?? null,
                'processing' => $analysis['processing'] ?? null,
                'explanation' => $analysis['explanation'] ?? null,
                'raw' => $analysis['raw'] ?? $analysis,
            ],
        ])->save();

        $this->logActivity($scan->user, 'scan_analyzed', 'Hasil analisis scan sampah tersedia.', [
            'scan_id' => $scan->id,
            'analysis_mode' => $mode,
            'recommendation_type' => $recommendation,
            'destination' => $analysis['destination'] ?? null,
        ]);

        try {
            $this->coinService->awardForScan($scan);
        } catch (Throwable $exception) {
            report($exception);
        }

        ScanAnalysisCompleted::dispatch($scan->fresh());
    }

    public function markFailed(WasteScan $scan, string $reason, array $context = []): void
    {
        $scan->forceFill([
            'analysis_status' => WasteScan::STATUS_FAILED,
            'analysis_result' => [
                'error' => $reason,
                'context' => $context,
            ],
        ])->save();

        $this->logActivity($scan->user, 'scan_failed', 'Analisis scan sampah gagal.', [
            'scan_id' => $scan->id,
            'reason' => $reason,
        ]);
    }

    public function delete(WasteScan $scan): void
    {
        $disk = (string) config('services.ecocycle.scan_disk', 'local');

        Storage::disk($disk)->delete($scan->image_path);

        $this->logActivity($scan->user, 'scan_deleted', 'Menghapus riwayat scan sampah.', [
            'scan_id' => $scan->id,
        ]);

        $scan->delete();
    }

    public function markProcessing(WasteScan $scan): void
    {
        $scan->forceFill(['analysis_status' => WasteScan::STATUS_PROCESSING])->save();
    }

    private function resolveWasteType(array $analysis): ?WasteType
    {
        $slug = $analysis['waste_slug'] ?? null;
        $name = $analysis['waste_name'] ?? null;

        return WasteType::query()
            ->with('category')
            ->when($slug, fn ($query) => $query->where('slug', $slug))
            ->when(! $slug && $name, fn ($query) => $query->whereRaw('LOWER(name) = ?', [mb_strtolower($name)]))
            ->when($slug && $name, fn ($query) => $query->whereRaw('LOWER(name) = ?', [mb_strtolower($name)]))
            ->first();
    }

    private function recommendationFromRules(?WasteType $wasteType): ?string
    {
        if (! $wasteType) {
            return null;
        }

        $methodType = $wasteType->processingRules()
            ->join('processing_methods', 'processing_methods.id', '=', 'waste_processing_rules.processing_method_id')
            ->orderByDesc('waste_processing_rules.suitability')
            ->value('processing_methods.type');

        return in_array($methodType, [
            ProcessingMethod::TYPE_FERTILIZER,
            ProcessingMethod::TYPE_ANIMAL_FEED,
            ProcessingMethod::TYPE_RECYCLING,
            ProcessingMethod::TYPE_OTHER,
        ], true) ? $methodType : null;
    }

    private function normalizeConfidence(mixed $confidence): ?float
    {
        if (! is_numeric($confidence)) {
            return null;
        }

        $value = (float) $confidence;

        if ($value > 1) {
            $value = $value / 100;
        }

        return max(0, min(1, $value));
    }

    private function logActivity(User $user, string $type, string $description, array $metadata = []): void
    {
        try {
            UserActivity::create([
                'user_id' => $user->id,
                'activity_type' => $type,
                'description' => $description,
                'metadata' => $metadata,
            ]);
        } catch (Throwable) {
            // Activity logging must never block the main scan flow.
        }
    }
}
