@php($wasteType = $wasteType ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="waste_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('waste_category_id', $wasteType?->waste_category_id) === $category->id)>
                    {{ $category->name }} ({{ $category->type }})
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Jenis</label>
        <input name="name" required value="{{ old('name', $wasteType?->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug (opsional)</label>
        <input name="slug" value="{{ old('slug', $wasteType?->slug) }}" placeholder="otomatis dari nama" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $wasteType?->description) }}</textarea>
    </div>
</div>
