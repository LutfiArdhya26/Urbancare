@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Petugas</h1>
    <p class="mt-2 text-lg">Selamat datang, {{ auth()->user()->name }}</p>
    <p class="mt-1 text-gray-600">Dashboard petugas dikembangkan di Sprint 2.</p>
@endsection
