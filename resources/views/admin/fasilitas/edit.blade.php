@extends('layouts.app')

@section('title', 'Ubah Fasilitas Kota')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Ubah Fasilitas Kota</h1>

    <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas) }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.fasilitas._form')
    </form>
@endsection
