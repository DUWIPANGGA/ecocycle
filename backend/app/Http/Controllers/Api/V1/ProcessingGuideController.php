<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProcessingGuideResource;
use App\Models\ProcessingGuide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProcessingGuideController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 15)));

        $guides = ProcessingGuide::query()
            ->published()
            ->with('processingMethod')
            ->when($request->filled('type'), function ($query) use ($request) {
                $type = (string) $request->string('type');
                $query->whereHas('processingMethod', fn ($method) => $method->where('type', $type));
            })
            ->when($request->filled('method'), function ($query) use ($request) {
                $slug = (string) $request->string('method');
                $query->whereHas('processingMethod', fn ($method) => $method->where('slug', $slug));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(title) LIKE ?', [$term]);
            })
            ->orderBy('title')
            ->paginate($perPage);

        return $this->success(
            ProcessingGuideResource::collection($guides)->resolve(),
            'Panduan pengolahan berhasil diambil.',
            200,
            [
                'current_page' => $guides->currentPage(),
                'per_page' => $guides->perPage(),
                'total' => $guides->total(),
                'last_page' => $guides->lastPage(),
            ]
        );
    }

    public function show(int $id): JsonResponse
    {
        $guide = ProcessingGuide::query()
            ->published()
            ->with('processingMethod')
            ->findOrFail($id);

        return $this->success(new ProcessingGuideResource($guide), 'Detail panduan pengolahan berhasil diambil.');
    }
}
