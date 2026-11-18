@extends('layouts.app')

@section('title', 'Ubah Prioritas')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Ubah Prioritas</h1>

    <form method="POST" action="{{ route('admin.prioritas.update', $prioritas) }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.prioritas._form')
    </form>
@endsection
