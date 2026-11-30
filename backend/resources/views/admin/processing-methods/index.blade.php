@extends('admin.layouts.app')

@section('title', 'Metode Pengolahan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari metode..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua tipe</option>
                @foreach (['fertilizer', 'animal_feed', 'recycling', 'other'] as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>
        <a href="{{ route('admin.processing-methods.create') }}" class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Tambah Metode</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Aturan</th>
                    <th class="px-4 py-3">Panduan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($methods as $method)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium">{{ $method->name }}<div class="text-xs text-slate-400">{{ $method->slug }}</div></td>
                        <td class="px-4 py-3">{{ $method->type }}</td>
                        <td class="px-4 py-3">{{ $method->rules_count }}</td>
                        <td class="px-4 py-3">{{ $method->guides_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.processing-methods.edit', $method) }}" class="text-xs font-medium text-eco-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.processing-methods.destroy', $method) }}" class="ml-3 inline" onsubmit="return confirm('Hapus metode ini? Aturan dan panduan terkait akan terhapus.')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada metode.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $methods->links() }}</div>
    </div>
@endsection
