@php($method = $method ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Metode</label>
        <input name="name" required value="{{ old('name', $method?->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug (opsional)</label>
        <input name="slug" value="{{ old('slug', $method?->slug) }}" placeholder="otomatis dari nama" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tipe</label>
        <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach (['fertilizer' => 'Pupuk', 'animal_feed' => 'Pakan Ternak', 'recycling' => 'Daur Ulang', 'other' => 'Lainnya'] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $method?->type) === $value)>{{ $label }} ({{ $value }})</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $method?->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Informasi Keamanan</label>
        <textarea name="safety_information" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('safety_information', $method?->safety_information) }}</textarea>
    </div>
</div>
