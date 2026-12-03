@extends('layouts.app')

@section('title', 'Tambah Material')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.inventaris.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-brand-700">
            <span aria-hidden="true">&larr;</span> Kembali ke Inventaris Material
        </a>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Tambah Material</h1>
        <p class="mt-0.5 text-sm text-gray-600">Catat material baru beserta jumlah stok awalnya ke dalam inventaris.</p>
    </div>

    <div class="max-w-xl">
        <x-alert-notifikasi />

        <form method="POST" action="{{ route('admin.inventaris.store') }}" novalidate class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs">
            @csrf
            @include('admin.inventaris._form')
        </form>
    </div>
@endsection
