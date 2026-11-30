@extends('admin.layouts.app')

@section('title', 'Tambah Kategori Sampah')

@section('content')
    <form method="POST" action="{{ route('admin.waste-categories.store') }}" class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.waste-categories._form', ['category' => null])
        <div class="mt-6 flex gap-2">
            <button class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Simpan</button>
            <a href="{{ route('admin.waste-categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Batal</a>
        </div>
    </form>
@endsection
