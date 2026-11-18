@extends('layouts.app')

@section('title', 'Tambah Fasilitas Kota')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Tambah Fasilitas Kota</h1>

    <form method="POST" action="{{ route('admin.fasilitas.store') }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @include('admin.fasilitas._form')
    </form>
@endsection
