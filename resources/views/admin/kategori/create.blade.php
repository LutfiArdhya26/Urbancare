@extends('layouts.app')

@section('title', 'Tambah Kategori Masalah')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Tambah Kategori Masalah</h1>

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @include('admin.kategori._form')
    </form>
@endsection
