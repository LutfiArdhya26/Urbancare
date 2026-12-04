@extends('layouts.app')

@section('title', 'Tambah Unit Penanganan')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.unit.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-brand-700">
            <span aria-hidden="true">&larr;</span> Kembali ke Daftar Unit
        </a>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Tambah Unit Penanganan</h1>
        <p class="mt-0.5 text-sm text-gray-600">Tambahkan instansi atau tim teknis baru untuk penanganan laporan.</p>
    </div>

    <div class="max-w-xl">
        <x-alert-notifikasi />

        <form method="POST" action="{{ route('admin.unit.store') }}" novalidate class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs">
            @csrf
            @include('admin.unit._form')
        </form>
    </div>
@endsection
