<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use Illuminate\Database\Seeder;

class KategoriMasalahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Jalan Rusak' => 'Jalan berlubang, retak, bergelombang, atau amblas.',
            'Lampu Penerangan Mati' => 'Lampu penerangan jalan umum mati atau berkedip.',
            'Trotoar Bermasalah' => 'Trotoar rusak, berlubang, atau terhalang.',
            'Drainase Bermasalah' => 'Saluran air tersumbat, rusak, atau meluap.',
            'Taman Kurang Terawat' => 'Taman kota kotor, rusak, atau tidak terawat.',
            'Fasilitas Umum Lainnya' => 'Kerusakan fasilitas umum di luar kategori di atas.',
        ];

        foreach ($data as $nama => $deskripsi) {
            KategoriMasalah::updateOrCreate(
                ['nama_kategori' => $nama],
                ['deskripsi' => $deskripsi],
            );
        }
    }
}
