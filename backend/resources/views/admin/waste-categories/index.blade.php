@extends('admin.layouts.app')

@section('title', 'Kategori Sampah')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari kategori..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Cari</button>
        </form>
        <a href="{{ route('admin.waste-categories.create') }}" class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Tambah Kategori</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categories as $category)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 uppercase">{{ $category->type }}</td>
                        <td class="px-4 py-3">{{ $category->waste_types_count }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs {{ $category->is_active ? 'bg-eco-100 text-eco-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.waste-categories.edit', $category) }}" class="text-xs font-medium text-eco-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.waste-categories.destroy', $category) }}" class="ml-3 inline" onsubmit="return confirm('Hapus kategori ini? Jenis sampah terkait juga akan terhapus.')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $categories->links() }}</div>
    </div>
@endsection
