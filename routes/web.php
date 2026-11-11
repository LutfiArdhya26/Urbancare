<?php

use App\Http\Controllers\Api\WilayahController as ApiWilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// === PBI-02: Wilayah & Kategori (Rafli) ===
Route::get('/wilayah/{kecamatan}/kelurahan', [ApiWilayahController::class, 'kelurahan'])
    ->name('wilayah.kelurahan');
// === Akhir PBI-02 ===
