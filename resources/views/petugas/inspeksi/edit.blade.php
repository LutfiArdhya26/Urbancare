@extends('layouts.app')

@section('title', 'Ubah Inspeksi Fasilitas')

@section('content')
    <div class="mb-5">
        <a href="{{ route('petugas.inspeksi.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-brand-700">
            <span aria-hidden="true">&larr;</span> Kembali ke Daftar Inspeksi
        </a>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Ubah Inspeksi Fasilitas</h1>
        <p class="mt-0.5 text-sm text-gray-600">Perbarui tanggal pemeriksaan, status kondisi, atau catatan hasil inspeksi lapangan.</p>
    </div>

    <div class="max-w-2xl">
        <x-alert-notifikasi />

        <form method="POST" action="{{ route('petugas.inspeksi.update', $inspeksi) }}" novalidate class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs">
            @csrf
            @method('PUT')
            @include('petugas.inspeksi._form')
        </form>
    </div>
@endsection
