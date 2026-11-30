@extends('admin.layouts.app')

@section('title', 'Riwayat Scan')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari label atau email..." class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach (['pending', 'processing', 'completed', 'failed'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <select name="mode" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua mode</option>
            <option value="simulation" @selected(request('mode') === 'simulation')>simulation</option>
            <option value="production" @selected(request('mode') === 'production')>production</option>
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Sampah</th>
                        <th class="px-4 py-3">Rekomendasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Mode</th>
                        <th class="px-4 py-3">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($scans as $scan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-400">{{ $scan->id }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.scans.show', $scan) }}" class="font-medium text-eco-700 hover:underline">{{ $scan->user?->name }}</a>
                                <div class="text-xs text-slate-400">{{ $scan->user?->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $scan->waste_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $scan->recommendation_type ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs
                                    @class([
                                        'bg-amber-100 text-amber-700' => in_array($scan->analysis_status, ['pending', 'processing']),
                                        'bg-eco-100 text-eco-700' => $scan->analysis_status === 'completed',
                                        'bg-red-100 text-red-700' => $scan->analysis_status === 'failed',
                                    ])">{{ $scan->analysis_status }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $scan->analysis_mode ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $scan->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada scan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $scans->links() }}</div>
    </div>
@endsection
