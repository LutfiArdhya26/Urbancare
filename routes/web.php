<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\WilayahController as ApiWilayahController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Warga\BerandaController;
use Illuminate\Support\Facades\Route;

// === PBI-01: Autentikasi & Beranda (Siti) ===
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.proses');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.proses');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

// sementara — diganti oleh PBI-07 (Rafli)
Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
    ->middleware(['auth', 'role:petugas'])
    ->name('petugas.dashboard');
// === Akhir PBI-01 ===

// === PBI-02: Wilayah & Kategori (Rafli) ===
Route::get('/wilayah/{kecamatan}/kelurahan', [ApiWilayahController::class, 'kelurahan'])
    ->name('wilayah.kelurahan');
// === Akhir PBI-02 ===
