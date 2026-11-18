<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use Illuminate\Database\Seeder;

class UnitPenangananSeeder extends Seeder
{
    /**
     * Membutuhkan KategoriMasalahSeeder dijalankan lebih dulu.
     */
    public function run(): void
    {
        $data = [
            ['Dinas Pekerjaan Umum dan Penataan Ruang (PUPR)', 'Jalan Rusak', '022-7207111'],
            ['Dinas PUPR — Bidang Trotoar', 'Trotoar Bermasalah', '022-7207112'],
            ['Dinas PUPR — Bidang Drainase', 'Drainase Bermasalah', '022-7207113'],
            ['Dinas Perhubungan', 'Lampu Penerangan Mati', '022-7208555'],
            ['Dinas Lingkungan Hidup dan Pertamanan', 'Taman Kurang Terawat', '022-7271434'],
            ['UPT Fasilitas Umum', 'Fasilitas Umum Lainnya', '022-4231921'],
        ];

        foreach ($data as [$namaUnit, $namaKategori, $kontak]) {
            $kategori = KategoriMasalah::where('nama_kategori', $namaKategori)->firstOrFail();

            UnitPenanganan::updateOrCreate(
                ['nama_unit' => $namaUnit],
                ['id_kategori' => $kategori->id_kategori, 'kontak' => $kontak],
            );
        }
    }
}
