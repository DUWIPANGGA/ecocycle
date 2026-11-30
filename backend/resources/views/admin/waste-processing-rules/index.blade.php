@extends('admin.layouts.app')

@section('title', 'Aturan Rekomendasi')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="waste_type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua jenis sampah</option>
                @foreach ($wasteTypes as $type)
                    <option value="{{ $type->id }}" @selected((string) request('waste_type') === (string) $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
            <select name="method" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua metode</option>
                @foreach ($methods as $method)
                    <option value="{{ $method->id }}" @selected((string) request('method') === (string) $method->id)>{{ $method->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>
        <a href="{{ route('admin.waste-processing-rules.create') }}" class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Tambah Aturan</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Jenis Sampah</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Kesesuaian</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rules as $rule)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium">{{ $rule->wasteType?->name }}<div class="text-xs text-slate-400">{{ $rule->wasteType?->category?->name }}</div></td>
                        <td class="px-4 py-3">{{ $rule->processingMethod?->name }}</td>
                        <td class="px-4 py-3">{{ number_format((float) $rule->suitability, 2) }}%</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.waste-processing-rules.edit', $rule) }}" class="text-xs font-medium text-eco-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.waste-processing-rules.destroy', $rule) }}" class="ml-3 inline" onsubmit="return confirm('Hapus aturan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada aturan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-4 py-3">{{ $rules->links() }}</div>
    </div>
@endsection
