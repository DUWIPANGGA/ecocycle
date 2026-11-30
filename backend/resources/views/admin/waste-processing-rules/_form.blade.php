@php($rule = $rule ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Jenis Sampah</label>
        <select name="waste_type_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach ($wasteTypes as $type)
                <option value="{{ $type->id }}" @selected((int) old('waste_type_id', $rule?->waste_type_id) === $type->id)>{{ $type->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Metode Pengolahan</label>
        <select name="processing_method_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach ($methods as $method)
                <option value="{{ $method->id }}" @selected((int) old('processing_method_id', $rule?->processing_method_id) === $method->id)>{{ $method->name }} ({{ $method->type }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kesesuaian (0-100)</label>
        <input type="number" min="0" max="100" step="0.01" name="suitability" required value="{{ old('suitability', $rule?->suitability ?? 80) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Instruksi (satu per baris)</label>
        <textarea name="instructions" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('instructions', implode("\n", $rule?->instructions ?? [])) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Peringatan (satu per baris)</label>
        <textarea name="warnings" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('warnings', implode("\n", $rule?->warnings ?? [])) }}</textarea>
    </div>
</div>
