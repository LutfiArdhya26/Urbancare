<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\KategoriMasalah;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && ! $user->isWarga()) {
            return redirect()->route($user->dashboardRoute());
        }

        return view('warga.beranda', [
            'daftarKategori' => KategoriMasalah::orderBy('nama_kategori')->get(),
        ]);
    }
}
