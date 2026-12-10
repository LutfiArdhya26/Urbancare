@extends('layouts.warga')

@section('title', 'Ubah Ulasan Penanganan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('warga.ulasan.index') }}" class="text-sm text-brand-700 hover:underline">&larr; Kembali ke Ulasan Saya</a>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Ubah Ulasan Penanganan</h1>
    </div>

    @include('warga.ulasan._form', [
        'ulasan' => $ulasan,
        'action' => route('warga.ulasan.update', $ulasan),
        'method' => 'PUT',
        'tombol' => 'Simpan Perubahan',
    ])
@endsection
