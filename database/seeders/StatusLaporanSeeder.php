<?php

namespace Database\Seeders;

use App\Models\StatusLaporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            StatusLaporan::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            StatusLaporan::DIVERIFIKASI => 'Diverifikasi',
            StatusLaporan::DITUGASKAN => 'Ditugaskan',
            StatusLaporan::DIPROSES => 'Diproses',
            StatusLaporan::SELESAI => 'Selesai',
            StatusLaporan::DITOLAK => 'Ditolak',
        ];

        foreach ($data as $id => $nama) {
            DB::table('status_laporan')->updateOrInsert(
                ['id_status' => $id],
                ['nama_status' => $nama],
            );
        }
    }
}
