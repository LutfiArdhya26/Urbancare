@extends('layouts.app')

@section('title', 'Ubah Unit Penanganan')

@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Ubah Unit Penanganan</h1>

    <form method="POST" action="{{ route('admin.unit.update', $unit) }}" class="max-w-xl rounded-lg border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.unit._form')
    </form>
@endsection
