<?php

namespace Database\Seeders;

use App\Models\FasilitasKota;
use App\Models\JadwalPenanganan;
use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class JadwalPenangananSeeder extends Seeder
{
    /**
     * Membutuhkan data master dan minimal satu laporan bertugas tersedia.
     */
    public function run(): void
    {
        if (User::where('role', User::ROLE_PETUGAS)->count() === 0) {
            $this->call(UserSeeder::class);
        }
        if (Wilayah::count() === 0) {
            $this->call(WilayahSeeder::class);
        }
        if (KategoriMasalah::count() === 0) {
            $this->call(KategoriMasalahSeeder::class);
        }
        if (StatusLaporan::count() === 0) {
            $this->call(StatusLaporanSeeder::class);
        }
        if (Prioritas::count() === 0) {
            $this->call(PrioritasSeeder::class);
        }
        if (FasilitasKota::count() === 0) {
            $this->call(FasilitasKotaSeeder::class);
        }
        if (UnitPenanganan::count() === 0) {
            $this->call(UnitPenangananSeeder::class);
        }
        if (Laporan::whereNotNull('id_petugas')->count() === 0) {
            $this->call(LaporanContohSeeder::class);
        }

        $laporanBertugas = Laporan::whereNotNull('id_petugas')
            ->orderBy('id_laporan')
            ->get();

        if ($laporanBertugas->isEmpty()) {
            return;
        }

        $laporanUtama = $laporanBertugas->first();
        $idPetugasUtama = (int) $laporanUtama->id_petugas;

        $daftarJadwal = [
            [
                'id_laporan' => $laporanUtama->id_laporan,
                'id_petugas' => $idPetugasUtama,
                'tanggal_kunjungan' => now()->subDays(1)->toDateString(),
                'waktu_mulai' => '09:00',
                'estimasi_selesai' => now()->subDays(1)->toDateString(),
                'rencana_tindakan' => 'Survei awal lokasi kerusakan, pengukuran dimensi area terdampak, serta inventarisasi kebutuhan material perbaikan.',
                'status' => JadwalPenanganan::STATUS_SELESAI,
            ],
            [
                'id_laporan' => $laporanUtama->id_laporan,
                'id_petugas' => $idPetugasUtama,
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_mulai' => '08:30',
                'estimasi_selesai' => now()->addDays(1)->toDateString(),
                'rencana_tindakan' => 'Pembongkaran bagian fasilitas yang rusak dan pemasangan komponen pengganti beserta penguatan rangka struktur.',
                'status' => JadwalPenanganan::STATUS_DIKERJAKAN,
            ],
            [
                'id_laporan' => $laporanUtama->id_laporan,
                'id_petugas' => $idPetugasUtama,
                'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
                'waktu_mulai' => '10:00',
                'estimasi_selesai' => now()->addDays(2)->toDateString(),
                'rencana_tindakan' => 'Penyelesaian akhir pengecatan pelindung, uji kelayakan fungsi fasilitas, dan pembersihan sisa material kerja.',
                'status' => JadwalPenanganan::STATUS_TERJADWAL,
            ],
        ];

        foreach ($laporanBertugas->slice(1) as $laporanTambahan) {
            $daftarJadwal[] = [
                'id_laporan' => $laporanTambahan->id_laporan,
                'id_petugas' => (int) $laporanTambahan->id_petugas,
                'tanggal_kunjungan' => now()->addDays(1)->toDateString(),
                'waktu_mulai' => '08:00',
                'estimasi_selesai' => now()->addDays(2)->toDateString(),
                'rencana_tindakan' => 'Pelaksanaan perbaikan teknis lapangan dan pemeriksaan keamanan fasilitas bersama tim unit penanganan.',
                'status' => JadwalPenanganan::STATUS_TERJADWAL,
            ];
        }

        foreach ($daftarJadwal as $baris) {
            JadwalPenanganan::updateOrCreate(
                [
                    'id_laporan' => $baris['id_laporan'],
                    'id_petugas' => $baris['id_petugas'],
                    'status' => $baris['status'],
                ],
                [
                    'tanggal_kunjungan' => $baris['tanggal_kunjungan'],
                    'waktu_mulai' => $baris['waktu_mulai'],
                    'estimasi_selesai' => $baris['estimasi_selesai'],
                    'rencana_tindakan' => $baris['rencana_tindakan'],
                ],
            );
        }
    }
}
