@extends('admin.layouts.app')

@section('title', 'Edit Aturan Rekomendasi')

@section('content')
    <form method="POST" action="{{ route('admin.waste-processing-rules.update', $rule) }}" class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        @include('admin.waste-processing-rules._form', ['rule' => $rule])
        <div class="mt-6 flex gap-2">
            <button class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Simpan Perubahan</button>
            <a href="{{ route('admin.waste-processing-rules.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Batal</a>
        </div>
    </form>
@endsection
