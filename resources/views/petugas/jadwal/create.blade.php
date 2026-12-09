@extends('layouts.app')

@section('title', 'Buat Jadwal Penanganan')

@section('content')
    <div class="mb-5">
        <a href="{{ route('petugas.jadwal.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-brand-700">
            <span aria-hidden="true">&larr;</span> Kembali ke Daftar Jadwal
        </a>
        <h1 class="mt-2 text-2xl font-bold text-gray-900">Buat Jadwal Penanganan</h1>
        <p class="mt-0.5 text-sm text-gray-600">Tetapkan jadwal kunjungan lapangan dan rencana tindakan perbaikan pada laporan tugas Anda.</p>
    </div>

    <div class="max-w-2xl">
        <x-alert-notifikasi />

        <form method="POST" action="{{ route('petugas.jadwal.store') }}" novalidate class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs">
            @csrf
            @include('petugas.jadwal._form')
        </form>
    </div>
@endsection
