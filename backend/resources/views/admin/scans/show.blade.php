@extends('admin.layouts.app')

@section('title', 'Detail Scan #'.$scan->id)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('admin.scans.index') }}" class="text-sm text-eco-700 hover:underline">&larr; Kembali ke riwayat</a>
        <form method="POST" action="{{ route('admin.scans.retry', $scan) }}">
            @csrf
            <button class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-white hover:bg-amber-600">Analisis Ulang</button>
        </form>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-1">
            <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
                <img src="{{ route('admin.scans.image', $scan) }}" alt="Foto scan" class="w-full rounded-lg object-cover">
            </div>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Informasi Scan</h2>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs uppercase text-slate-400">Pengguna</dt><dd>{{ $scan->user?->name }} ({{ $scan->user?->email }})</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Status</dt><dd>{{ $scan->analysis_status }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Mode</dt><dd>{{ $scan->analysis_mode ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Nama Sampah</dt><dd>{{ $scan->waste_name ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Kategori</dt><dd>{{ $scan->waste_category ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Tipe</dt><dd>{{ $scan->waste_type ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Rekomendasi</dt><dd>{{ $scan->recommendation_type ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Confidence</dt><dd>{{ $scan->confidence !== null ? number_format((float) $scan->confidence * 100, 2).'%' : '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Waktu Scan</dt><dd>{{ $scan->scanned_at?->format('d M Y H:i:s') ?? '—' }}</dd></div>
                    <div><dt class="text-xs uppercase text-slate-400">Dibuat</dt><dd>{{ $scan->created_at?->format('d M Y H:i:s') }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Hasil Analisis (JSON)</h2>
                <pre class="mt-3 max-h-96 overflow-auto rounded-lg bg-slate-900 p-4 text-xs text-slate-100">{{ json_encode($scan->analysis_result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '—' }}</pre>
            </div>
        </div>
    </div>
@endsection
