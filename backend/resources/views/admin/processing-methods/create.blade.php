@extends('admin.layouts.app')

@section('title', 'Tambah Metode Pengolahan')

@section('content')
    <form method="POST" action="{{ route('admin.processing-methods.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.processing-methods._form', ['method' => null])
        <div class="mt-6 flex gap-2">
            <button class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Simpan</button>
            <a href="{{ route('admin.processing-methods.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Batal</a>
        </div>
    </form>
@endsection
