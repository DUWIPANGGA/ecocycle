@extends('admin.layouts.app')

@section('title', 'Edit Panduan Pengolahan')

@section('content')
    <form method="POST" action="{{ route('admin.processing-guides.update', $guide) }}" enctype="multipart/form-data" class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        @include('admin.processing-guides._form', ['guide' => $guide])
        <div class="mt-6 flex gap-2">
            <button class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Simpan Perubahan</button>
            <a href="{{ route('admin.processing-guides.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Batal</a>
        </div>
    </form>
@endsection
