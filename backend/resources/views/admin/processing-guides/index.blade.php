@extends('admin.layouts.app')

@section('title', 'Panduan Pengolahan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari panduan..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua tipe</option>
                @foreach (['fertilizer', 'animal_feed', 'recycling', 'other'] as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>
        <a href="{{ route('admin.processing-guides.create') }}" class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Tambah Panduan</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($guides as $guide)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium">{{ $guide->title }}</td>
                        <td class="px-4 py-3">{{ $guide->processingMethod?->name }}</td>
                        <td class="px-4 py-3">{{ $guide->estimated_duration ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $guide->is_published ? 'bg-eco-100 text-eco-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $guide->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.processing-guides.edit', $guide) }}" class="text-xs font-medium text-eco-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.processing-guides.destroy', $guide) }}" class="ml-3 inline" onsubmit="return confirm('Hapus panduan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada panduan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $guides->links() }}</div>
    </div>
@endsection
