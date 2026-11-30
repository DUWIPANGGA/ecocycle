<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessingMethodRequest;
use App\Models\ProcessingMethod;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcessingMethodController extends Controller
{
    public function index(Request $request): View
    {
        $methods = ProcessingMethod::query()
            ->withCount(['rules', 'guides'])
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.processing-methods.index', compact('methods'));
    }

    public function create(): View
    {
        return view('admin.processing-methods.create');
    }

    public function store(ProcessingMethodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::unique(ProcessingMethod::class, $data['name']);

        ProcessingMethod::create($data);

        return redirect()->route('admin.processing-methods.index')
            ->with('success', 'Metode pengolahan berhasil ditambahkan.');
    }

    public function edit(ProcessingMethod $processingMethod): View
    {
        return view('admin.processing-methods.edit', ['method' => $processingMethod]);
    }

    public function update(ProcessingMethodRequest $request, ProcessingMethod $processingMethod): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null)
            ?: SlugGenerator::unique(ProcessingMethod::class, $data['name'], $processingMethod->id);

        $processingMethod->update($data);

        return redirect()->route('admin.processing-methods.index')
            ->with('success', 'Metode pengolahan berhasil diperbarui.');
    }

    public function destroy(ProcessingMethod $processingMethod): RedirectResponse
    {
        $processingMethod->delete();

        return redirect()->route('admin.processing-methods.index')
            ->with('success', 'Metode pengolahan berhasil dihapus.');
    }
}
