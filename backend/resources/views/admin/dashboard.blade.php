@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    @php
        $cards = [
            ['Pengguna', $stats['users'], 'bg-sky-50 text-sky-700'],
            ['Total Scan', $stats['scans'], 'bg-eco-50 text-eco-700'],
            ['Analisis Gagal', $stats['failed_scans'], 'bg-red-50 text-red-700'],
            ['Menunggu Proses', $stats['pending_scans'], 'bg-amber-50 text-amber-700'],
            ['Kategori', $stats['categories'], 'bg-indigo-50 text-indigo-700'],
            ['Jenis Sampah', $stats['types'], 'bg-teal-50 text-teal-700'],
            ['Metode', $stats['methods'], 'bg-violet-50 text-violet-700'],
            ['Panduan', $stats['guides'], 'bg-rose-50 text-rose-700'],
        ];
        $mlReachable = (bool) ($mlHealth['reachable'] ?? false);
    @endphp

    <div class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $value, $classes])
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold">{{ $value }}</p>
                <span class="mt-2 inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $classes }}">data terkini</span>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h2 class="font-semibold">Scan Terbaru</h2>
                    <a href="{{ route('admin.scans.index') }}" class="text-sm text-eco-700 hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-2">Pengguna</th>
                                <th class="px-4 py-2">Sampah</th>
                                <th class="px-4 py-2">Status</th>
                                <th class="px-4 py-2">Mode</th>
                                <th class="px-4 py-2">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentScans as $scan)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2">
                                        <a href="{{ route('admin.scans.show', $scan) }}" class="text-eco-700 hover:underline">
                                            {{ $scan->user?->name ?? '—' }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-2">{{ $scan->waste_name ?? 'Belum teridentifikasi' }}</td>
                                    <td class="px-4 py-2">
                                        <span class="rounded-full px-2 py-0.5 text-xs font-medium
                                            @class([
                                                'bg-amber-100 text-amber-700' => in_array($scan->analysis_status, ['pending', 'processing']),
                                                'bg-eco-100 text-eco-700' => $scan->analysis_status === 'completed',
                                                'bg-red-100 text-red-700' => $scan->analysis_status === 'failed',
                                            ])">
                                            {{ $scan->analysis_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $scan->analysis_mode ?? '—' }}</td>
                                    <td class="px-4 py-2 text-slate-500">{{ $scan->created_at?->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada scan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="font-semibold">Status ML Service</h2>
                <div class="mt-3 flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full {{ $mlReachable ? 'bg-eco-500' : 'bg-red-500' }}"></span>
                    <span class="text-sm {{ $mlReachable ? 'text-eco-700' : 'text-red-700' }}">
                        {{ $mlReachable ? 'Terhubung' : 'Tidak terhubung' }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $mlHealth['message'] ?? '' }}</p>
                <dl class="mt-4 grid grid-cols-2 gap-2 text-sm">
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Pending</dt><dd class="font-semibold">{{ $mlStatus['pending'] }}</dd></div>
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Processing</dt><dd class="font-semibold">{{ $mlStatus['processing'] }}</dd></div>
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Completed</dt><dd class="font-semibold">{{ $mlStatus['completed'] }}</dd></div>
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Failed</dt><dd class="font-semibold">{{ $mlStatus['failed'] }}</dd></div>
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Simulasi</dt><dd class="font-semibold">{{ $mlStatus['simulation'] }}</dd></div>
                    <div class="rounded-lg bg-slate-50 p-2"><dt class="text-xs text-slate-500">Produksi</dt><dd class="font-semibold">{{ $mlStatus['production'] }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="font-semibold">Analisis Gagal</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @forelse ($failedScans as $scan)
                        <li class="rounded-lg border border-red-100 bg-red-50 p-2">
                            <a href="{{ route('admin.scans.show', $scan) }}" class="font-medium text-red-700 hover:underline">
                                #{{ $scan->id }} — {{ $scan->waste_name ?? 'Tanpa label' }}
                            </a>
                            <p class="text-xs text-red-600">{{ $scan->user?->email }} · {{ $scan->created_at?->diffForHumans() }}</p>
                        </li>
                    @empty
                        <li class="text-slate-400">Tidak ada analisis gagal.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
