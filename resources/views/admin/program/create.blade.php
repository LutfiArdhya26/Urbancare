@extends('layouts.app')

@section('title', 'Tambah Program Pemeliharaan Kota')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.program.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Daftar Program</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Tambah Program Pemeliharaan Kota</h1>
    </div>

    <form method="POST" action="{{ route('admin.program.store') }}" class="max-w-2xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @include('admin.program._form', ['tombolSimpan' => 'Simpan Program'])
    </form>
@endsection
