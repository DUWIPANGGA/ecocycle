@php($guide = $guide ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Metode Pengolahan</label>
        <select name="processing_method_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach ($methods as $method)
                <option value="{{ $method->id }}" @selected((int) old('processing_method_id', $guide?->processing_method_id) === $method->id)>
                    {{ $method->name }} ({{ $method->type }})
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Judul</label>
        <input name="title" required value="{{ old('title', $guide?->title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $guide?->description) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Langkah (satu per baris)</label>
        <textarea name="steps" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('steps', implode("\n", $guide?->steps ?? [])) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Catatan Keamanan (satu per baris)</label>
        <textarea name="safety_notes" rows="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('safety_notes', implode("\n", $guide?->safety_notes ?? [])) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Estimasi Durasi</label>
        <input name="estimated_duration" value="{{ old('estimated_duration', $guide?->estimated_duration) }}" placeholder="contoh: 2-3 minggu" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Gambar (opsional)</label>
        <input type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @if ($guide?->image)
            <p class="mt-1 text-xs text-slate-500">Gambar saat ini: {{ $guide->image }}</p>
        @endif
    </div>
    <div>
        <input type="hidden" name="is_published" value="0">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $guide?->is_published)) class="rounded border-slate-300">
            Publikasikan panduan
        </label>
    </div>
</div>
