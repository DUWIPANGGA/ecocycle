<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\WasteCategoryResource;
use App\Models\WasteCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WasteCategoryController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $categories = WasteCategory::query()
            ->active()
            ->with('wasteTypes')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->get();

        return $this->success(
            WasteCategoryResource::collection($categories)->resolve(),
            'Kategori sampah berhasil diambil.'
        );
    }

    public function show(string $slug): JsonResponse
    {
        $category = WasteCategory::query()
            ->active()
            ->with('wasteTypes')
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->success(new WasteCategoryResource($category), 'Detail kategori sampah berhasil diambil.');
    }
}
