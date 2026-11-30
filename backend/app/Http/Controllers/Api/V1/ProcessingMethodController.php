<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProcessingMethodResource;
use App\Models\ProcessingMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProcessingMethodController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $methods = ProcessingMethod::query()
            ->with(['guides' => fn ($query) => $query->published()->orderBy('title')])
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->orderBy('name')
            ->get();

        return $this->success(
            ProcessingMethodResource::collection($methods)->resolve(),
            'Metode pengolahan berhasil diambil.'
        );
    }

    public function show(string $slug): JsonResponse
    {
        $method = ProcessingMethod::query()
            ->with([
                'guides' => fn ($query) => $query->published()->orderBy('title'),
                'rules.wasteType.category',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->success(new ProcessingMethodResource($method), 'Detail metode pengolahan berhasil diambil.');
    }
}
