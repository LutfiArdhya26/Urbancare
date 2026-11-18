@extends('layouts.warga')

@section('title', 'Ubah Laporan')

@section('content')
    <h1 class="mb-1 text-2xl font-bold text-gray-900">Ubah Laporan</h1>
    <p class="mb-4 font-mono text-sm text-gray-500">{{ $laporan->nomor_tiket }}</p>

    <form method="POST" action="{{ route('warga.laporan.update', $laporan) }}" enctype="multipart/form-data"
          class="max-w-2xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('warga.laporan._form')
    </form>
@endsection
