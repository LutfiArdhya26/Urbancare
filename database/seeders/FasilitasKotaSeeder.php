<?php

namespace Database\Seeders;

use App\Models\FasilitasKota;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class FasilitasKotaSeeder extends Seeder
{
    /**
     * Membutuhkan WilayahSeeder dijalankan lebih dulu.
     */
    public function run(): void
    {
        $data = [
            ['Jalan Ir. H. Juanda', 'Jalan', 'Dago', 'Jl. Ir. H. Juanda, Dago'],
            ['Lampu PJU Simpang Dago', 'Penerangan Jalan', 'Dago', 'Simpang Dago'],
            ['Trotoar Jalan Dipatiukur', 'Trotoar', 'Lebakgede', 'Jl. Dipatiukur'],
            ['Drainase Jalan Pasteur', 'Drainase', 'Pasteur', 'Jl. Dr. Djunjunan'],
            ['Taman Sukajadi', 'Taman', 'Sukagalih', 'Jl. Sukajadi'],
            ['Taman Lansia', 'Taman', 'Citarum', 'Jl. Cisangkuy'],
            ['Jalan Diponegoro', 'Jalan', 'Citarum', 'Jl. Diponegoro'],
            ['Halte Tamansari', 'Halte', 'Tamansari', 'Jl. Tamansari'],
        ];

        foreach ($data as [$nama, $jenis, $namaKelurahan, $alamat]) {
            $kelurahan = Wilayah::where('tingkat', Wilayah::TINGKAT_KELURAHAN)
                ->where('nama_wilayah', $namaKelurahan)
                ->firstOrFail();

            FasilitasKota::updateOrCreate(
                ['nama_fasilitas' => $nama, 'id_wilayah' => $kelurahan->id_wilayah],
                ['jenis' => $jenis, 'alamat' => $alamat],
            );
        }
    }
}
