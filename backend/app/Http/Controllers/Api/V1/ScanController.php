<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Scan\StoreScanRequest;
use App\Http\Resources\WasteScanResource;
use App\Models\WasteScan;
use App\Services\ScanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScanController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 15)));

        $scans = $request->user()->scans()
            ->when($request->filled('status'), fn ($query) => $query->where('analysis_status', $request->string('status')))
            ->when($request->filled('waste_type'), fn ($query) => $query->where('waste_type', $request->string('waste_type')))
            ->when($request->filled('recommendation_type'), fn ($query) => $query->where('recommendation_type', $request->string('recommendation_type')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(waste_name) LIKE ?', [$term]);
            })
            ->latest()
            ->paginate($perPage);

        return $this->success(
            WasteScanResource::collection($scans)->resolve(),
            'Riwayat scan berhasil diambil.',
            200,
            [
                'current_page' => $scans->currentPage(),
                'per_page' => $scans->perPage(),
                'total' => $scans->total(),
                'last_page' => $scans->lastPage(),
            ]
        );
    }

    public function store(StoreScanRequest $request, ScanService $scanService): JsonResponse
    {
        $scan = $scanService->create($request->user(), $request->file('image'));

        return $this->success(
            new WasteScanResource($scan->fresh()),
            'Foto sampah berhasil diunggah dan sedang dianalisis.',
            202
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $scan = WasteScan::findOrFail($id);
        $this->authorize('view', $scan);

        return $this->success(new WasteScanResource($scan), 'Detail scan berhasil diambil.');
    }

    public function destroy(Request $request, int $id, ScanService $scanService): JsonResponse
    {
        $scan = WasteScan::findOrFail($id);
        $this->authorize('delete', $scan);

        $scanService->delete($scan);

        return $this->success(null, 'Riwayat scan berhasil dihapus.');
    }

    public function image(Request $request, int $id): StreamedResponse
    {
        $scan = WasteScan::findOrFail($id);
        $this->authorize('view', $scan);

        $disk = (string) config('services.ecocycle.scan_disk', 'local');

        abort_unless(Storage::disk($disk)->exists($scan->image_path), 404, 'Gambar scan tidak ditemukan.');

        return Storage::disk($disk)->response($scan->image_path);
    }
}
