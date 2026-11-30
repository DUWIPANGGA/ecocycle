<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WasteProcessingRuleRequest;
use App\Models\ProcessingMethod;
use App\Models\WasteProcessingRule;
use App\Models\WasteType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteProcessingRuleController extends Controller
{
    public function index(Request $request): View
    {
        $rules = WasteProcessingRule::query()
            ->with(['wasteType.category', 'processingMethod'])
            ->when($request->filled('waste_type'), fn ($query) => $query->where('waste_type_id', $request->integer('waste_type')))
            ->when($request->filled('method'), fn ($query) => $query->where('processing_method_id', $request->integer('method')))
            ->orderByDesc('suitability')
            ->paginate(15)
            ->withQueryString();

        return view('admin.waste-processing-rules.index', [
            'rules' => $rules,
            'wasteTypes' => WasteType::orderBy('name')->get(),
            'methods' => ProcessingMethod::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.waste-processing-rules.create', [
            'wasteTypes' => WasteType::orderBy('name')->get(),
            'methods' => ProcessingMethod::orderBy('name')->get(),
        ]);
    }

    public function store(WasteProcessingRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['instructions'] = $data['instructions'] ?? [];
        $data['warnings'] = $data['warnings'] ?? [];

        WasteProcessingRule::create($data);

        return redirect()->route('admin.waste-processing-rules.index')
            ->with('success', 'Aturan rekomendasi berhasil ditambahkan.');
    }

    public function edit(WasteProcessingRule $wasteProcessingRule): View
    {
        return view('admin.waste-processing-rules.edit', [
            'rule' => $wasteProcessingRule,
            'wasteTypes' => WasteType::orderBy('name')->get(),
            'methods' => ProcessingMethod::orderBy('name')->get(),
        ]);
    }

    public function update(WasteProcessingRuleRequest $request, WasteProcessingRule $wasteProcessingRule): RedirectResponse
    {
        $data = $request->validated();
        $data['instructions'] = $data['instructions'] ?? [];
        $data['warnings'] = $data['warnings'] ?? [];

        $wasteProcessingRule->update($data);

        return redirect()->route('admin.waste-processing-rules.index')
            ->with('success', 'Aturan rekomendasi berhasil diperbarui.');
    }

    public function destroy(WasteProcessingRule $wasteProcessingRule): RedirectResponse
    {
        $wasteProcessingRule->delete();

        return redirect()->route('admin.waste-processing-rules.index')
            ->with('success', 'Aturan rekomendasi berhasil dihapus.');
    }
}
