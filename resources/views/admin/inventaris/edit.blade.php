@extends('layouts.app')

@section('title', 'Ubah Material')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Ubah Material</h1>

    <form method="POST" action="{{ route('admin.inventaris.update', $inventaris) }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.inventaris._form')
    </form>
@endsection
