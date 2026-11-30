<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WasteTypeRequest;
use App\Models\WasteCategory;
use App\Models\WasteType;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteTypeController extends Controller
{
    public function index(Request $request): View
    {
        $types = WasteType::query()
            ->with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('waste_category_id', $request->integer('category'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.waste-types.index', [
            'types' => $types,
            'categories' => WasteCategory::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.waste-types.create', [
            'categories' => WasteCategory::orderBy('name')->get(),
        ]);
    }

    public function store(WasteTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::unique(WasteType::class, $data['name']);

        WasteType::create($data);

        return redirect()->route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(WasteType $wasteType): View
    {
        return view('admin.waste-types.edit', [
            'wasteType' => $wasteType,
            'categories' => WasteCategory::orderBy('name')->get(),
        ]);
    }

    public function update(WasteTypeRequest $request, WasteType $wasteType): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null)
            ?: SlugGenerator::unique(WasteType::class, $data['name'], $wasteType->id);

        $wasteType->update($data);

        return redirect()->route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(WasteType $wasteType): RedirectResponse
    {
        $wasteType->delete();

        return redirect()->route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
