@extends('layouts.app')

@section('title', 'Tambah Material')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Tambah Material</h1>

    <form method="POST" action="{{ route('admin.inventaris.store') }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @include('admin.inventaris._form')
    </form>
@endsection
