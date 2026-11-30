<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessingGuideRequest;
use App\Models\ProcessingGuide;
use App\Models\ProcessingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProcessingGuideController extends Controller
{
    public function index(Request $request): View
    {
        $guides = ProcessingGuide::query()
            ->with('processingMethod')
            ->when($request->filled('type'), function ($query) use ($request) {
                $type = (string) $request->string('type');
                $query->whereHas('processingMethod', fn ($method) => $method->where('type', $type));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')).'%';
                $query->whereRaw('LOWER(title) LIKE ?', [$term]);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.processing-guides.index', compact('guides'));
    }

    public function create(): View
    {
        return view('admin.processing-guides.create', [
            'methods' => ProcessingMethod::orderBy('name')->get(),
        ]);
    }

    public function store(ProcessingGuideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['steps'] = $data['steps'] ?? [];
        $data['safety_notes'] = $data['safety_notes'] ?? [];
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('guides', 'public');
        }

        ProcessingGuide::create($data);

        return redirect()->route('admin.processing-guides.index')
            ->with('success', 'Panduan pengolahan berhasil ditambahkan.');
    }

    public function edit(ProcessingGuide $processingGuide): View
    {
        return view('admin.processing-guides.edit', [
            'guide' => $processingGuide,
            'methods' => ProcessingMethod::orderBy('name')->get(),
        ]);
    }

    public function update(ProcessingGuideRequest $request, ProcessingGuide $processingGuide): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $data['steps'] = $data['steps'] ?? [];
        $data['safety_notes'] = $data['safety_notes'] ?? [];
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($processingGuide->image) {
                Storage::disk('public')->delete($processingGuide->image);
            }

            $data['image'] = $request->file('image')->store('guides', 'public');
        }

        $processingGuide->update($data);

        return redirect()->route('admin.processing-guides.index')
            ->with('success', 'Panduan pengolahan berhasil diperbarui.');
    }

    public function destroy(ProcessingGuide $processingGuide): RedirectResponse
    {
        if ($processingGuide->image) {
            Storage::disk('public')->delete($processingGuide->image);
        }

        $processingGuide->delete();

        return redirect()->route('admin.processing-guides.index')
            ->with('success', 'Panduan pengolahan berhasil dihapus.');
    }
}
