@php($category = $category ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama</label>
        <input name="name" required value="{{ old('name', $category?->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Slug (opsional)</label>
        <input name="slug" value="{{ old('slug', $category?->slug) }}" placeholder="otomatis dari nama" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Tipe</label>
        <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="wet" @selected(old('type', $category?->type) === 'wet')>Basah (wet)</option>
            <option value="dry" @selected(old('type', $category?->type) === 'dry')>Kering (dry)</option>
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Icon (opsional)</label>
        <input name="icon" value="{{ old('icon', $category?->icon) }}" placeholder="contoh: eco" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $category?->description) }}</textarea>
    </div>
    <div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category?->is_active ?? true)) class="rounded border-slate-300">
            Aktif
        </label>
    </div>
</div>
