<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\WasteTypeResource;
use App\Models\WasteType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WasteTypeController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $types = WasteType::query()
            ->with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $request->string('category')));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->get();

        return $this->success(
            WasteTypeResource::collection($types)->resolve(),
            'Jenis sampah berhasil diambil.'
        );
    }

    public function show(string $slug): JsonResponse
    {
        $type = WasteType::query()
            ->with(['category', 'processingRules.processingMethod'])
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->success(new WasteTypeResource($type), 'Detail jenis sampah berhasil diambil.');
    }
}
