@extends('layouts.app')

@section('title', 'Ubah Material')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.inventaris.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-brand-700">
            <span aria-hidden="true">&larr;</span> Kembali ke Inventaris Material
        </a>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Ubah Material</h1>
        <p class="mt-0.5 text-sm text-gray-600">Perbarui nama, satuan, stok tersedia, atau keterangan material.</p>
    </div>

    <div class="max-w-xl">
        <x-alert-notifikasi />

        <form method="POST" action="{{ route('admin.inventaris.update', $inventaris) }}" novalidate class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs">
            @csrf
            @method('PUT')
            @include('admin.inventaris._form')
        </form>
    </div>
@endsection
