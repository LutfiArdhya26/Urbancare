@extends('layouts.warga')

@section('title', 'Buat Laporan')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Buat Laporan</h1>

    <form method="POST" action="{{ route('warga.laporan.store') }}" enctype="multipart/form-data"
          class="max-w-2xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @include('warga.laporan._form')
    </form>
@endsection
