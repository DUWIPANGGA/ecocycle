<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WasteCategoryRequest;
use App\Models\WasteCategory;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = WasteCategory::query()
            ->withCount('wasteTypes')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.waste-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.waste-categories.create');
    }

    public function store(WasteCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::unique(WasteCategory::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        WasteCategory::create($data);

        return redirect()->route('admin.waste-categories.index')
            ->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    public function edit(WasteCategory $wasteCategory): View
    {
        return view('admin.waste-categories.edit', ['category' => $wasteCategory]);
    }

    public function update(WasteCategoryRequest $request, WasteCategory $wasteCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null)
            ?: SlugGenerator::unique(WasteCategory::class, $data['name'], $wasteCategory->id);
        $data['is_active'] = $request->boolean('is_active');

        $wasteCategory->update($data);

        return redirect()->route('admin.waste-categories.index')
            ->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    public function destroy(WasteCategory $wasteCategory): RedirectResponse
    {
        $wasteCategory->delete();

        return redirect()->route('admin.waste-categories.index')
            ->with('success', 'Kategori sampah berhasil dihapus.');
    }
}
