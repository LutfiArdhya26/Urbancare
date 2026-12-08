<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\ProgresPenanganan;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class ProgresPenangananSeeder extends Seeder
{
    /**
     * Membutuhkan UserSeeder, WilayahSeeder, KategoriMasalahSeeder, PrioritasSeeder,
     * UnitPenangananSeeder, dan StatusLaporanSeeder.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $this->call(StatusLaporanSeeder::class);

        $petugas = User::where('email', 'petugas@urbancare.test')->firstOrFail();
        $pelapor = User::where('email', 'warga@urbancare.test')->firstOrFail();
        $kategoriJalan = KategoriMasalah::where('nama_kategori', 'Jalan Rusak')->firstOrFail();
        $kategoriLampu = KategoriMasalah::where('nama_kategori', 'Lampu Penerangan Mati')->firstOrFail();
        $kelurahanDago = Wilayah::where('tingkat', Wilayah::TINGKAT_KELURAHAN)
            ->where('nama_wilayah', 'Dago')
            ->firstOrFail();
        $prioritasTinggi = Prioritas::where('nama_prioritas', 'Tinggi')->firstOrFail();
        $prioritasSedang = Prioritas::where('nama_prioritas', 'Sedang')->firstOrFail();
        $unitJalan = UnitPenanganan::where('id_kategori', $kategoriJalan->id_kategori)->firstOrFail();
        $unitLampu = UnitPenanganan::where('id_kategori', $kategoriLampu->id_kategori)->firstOrFail();

        $laporanDiproses = Laporan::updateOrCreate(
            ['id_pelapor' => $pelapor->id_user, 'judul' => 'Perbaikan gorong-gorong Jl. Siliwangi'],
            [
                'id_kategori' => $kategoriJalan->id_kategori,
                'id_wilayah' => $kelurahanDago->id_wilayah,
                'id_status' => StatusLaporan::DIPROSES,
                'id_prioritas' => $prioritasTinggi->id_prioritas,
                'id_unit' => $unitJalan->id_unit,
                'id_petugas' => $petugas->id_user,
                'deskripsi' => 'Gorong-gorong amblas dan membutuhkan pemasangan tutup beton baru.',
                'alamat_lokasi' => 'Jl. Siliwangi No. 12, Dago',
            ],
        );

        $progresAwal = ProgresPenanganan::updateOrCreate(
            [
                'id_laporan' => $laporanDiproses->id_laporan,
                'id_petugas' => $petugas->id_user,
                'id_status' => StatusLaporan::DIPROSES,
                'catatan' => 'Tim lapangan sudah melakukan survei lokasi dan pembongkaran bagian yang rusak.',
            ],
            [
                'hasil_penanganan' => null,
            ],
        );

        Lampiran::updateOrCreate(
            [
                'id_laporan' => $laporanDiproses->id_laporan,
                'id_progres' => $progresAwal->id_progres,
                'jenis' => Lampiran::JENIS_BUKTI,
                'file_path' => 'penanganan/contoh-progres-gorong.jpg',
            ],
            ['uploaded_at' => now()],
        );

        $laporanSelesai = Laporan::updateOrCreate(
            ['id_pelapor' => $pelapor->id_user, 'judul' => 'Penggantian lampu PJU Jl. Tubagus Ismail'],
            [
                'id_kategori' => $kategoriLampu->id_kategori,
                'id_wilayah' => $kelurahanDago->id_wilayah,
                'id_status' => StatusLaporan::SELESAI,
                'id_prioritas' => $prioritasSedang->id_prioritas,
                'id_unit' => $unitLampu->id_unit,
                'id_petugas' => $petugas->id_user,
                'deskripsi' => 'Satu titik lampu PJU mati total sehingga jalan gelap pada malam hari.',
                'alamat_lokasi' => 'Jl. Tubagus Ismail Raya, Dago',
            ],
        );

        $progresSelesai = ProgresPenanganan::updateOrCreate(
            [
                'id_laporan' => $laporanSelesai->id_laporan,
                'id_petugas' => $petugas->id_user,
                'id_status' => StatusLaporan::SELESAI,
                'catatan' => 'Penggantian unit lampu LED PJU 90W dan pengecekan sambungan kabel selesai dilakukan.',
            ],
            [
                'hasil_penanganan' => 'Lampu PJU sudah menyala normal dan area jalan kembali terang.',
            ],
        );

        Lampiran::updateOrCreate(
            [
                'id_laporan' => $laporanSelesai->id_laporan,
                'id_progres' => $progresSelesai->id_progres,
                'jenis' => Lampiran::JENIS_BUKTI,
                'file_path' => 'penanganan/contoh-selesai-pju.jpg',
            ],
            ['uploaded_at' => now()],
        );
    }
}
