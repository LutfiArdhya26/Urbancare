<?php

namespace Database\Seeders;

use App\Models\FasilitasKota;
use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class LaporanContohSeeder extends Seeder
{
    /**
     * Membutuhkan UserSeeder, WilayahSeeder, KategoriMasalahSeeder, PrioritasSeeder,
     * FasilitasKotaSeeder, UnitPenangananSeeder, dan StatusLaporanSeeder.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $this->call(StatusLaporanSeeder::class);

        $petugas = User::where('email', 'petugas@urbancare.test')->firstOrFail();

        // [pelapor, judul, deskripsi, kategori, kelurahan, fasilitas, alamat, status, prioritas, hari lalu, alasan penolakan]
        $data = [
            ['warga@urbancare.test', 'Lubang besar di Jl. Ir. H. Juanda depan Dago Plaza',
                'Lubang di badan jalan sekitar satu meter dan cukup dalam. Sudah ada pengendara motor yang hampir terjatuh saat malam hari.',
                'Jalan Rusak', 'Dago', 'Jalan Ir. H. Juanda', 'Jl. Ir. H. Juanda, depan Dago Plaza',
                StatusLaporan::MENUNGGU_VERIFIKASI, null, 1, null],
            ['warga2@urbancare.test', 'Lampu PJU Simpang Dago mati sejak seminggu',
                'Lampu penerangan jalan di Simpang Dago mati sejak seminggu lalu sehingga persimpangan gelap dan rawan kecelakaan.',
                'Lampu Penerangan Mati', 'Dago', 'Lampu PJU Simpang Dago', 'Simpang Dago',
                StatusLaporan::MENUNGGU_VERIFIKASI, null, 3, null],
            ['warga@urbancare.test', 'Trotoar Jl. Dipatiukur berlubang dan membahayakan pejalan kaki',
                'Beberapa ubin trotoar terangkat dan berlubang di sepanjang depan kampus. Pejalan kaki terpaksa turun ke badan jalan.',
                'Trotoar Bermasalah', 'Lebakgede', 'Trotoar Jalan Dipatiukur', 'Jl. Dipatiukur, depan gerbang kampus',
                StatusLaporan::MENUNGGU_VERIFIKASI, null, 5, null],
            ['warga2@urbancare.test', 'Selokan Jl. Dr. Djunjunan meluap saat hujan',
                'Saluran air tersumbat sampah dan meluap ke jalan setiap kali hujan deras, air menggenang hingga satu jam.',
                'Drainase Bermasalah', 'Pasteur', 'Drainase Jalan Pasteur', 'Jl. Dr. Djunjunan dekat pintu tol Pasteur',
                StatusLaporan::MENUNGGU_VERIFIKASI, null, 7, null],
            ['warga@urbancare.test', 'Bangku dan rumput Taman Sukajadi rusak',
                'Beberapa bangku taman patah dan rumput mati di area bermain anak. Perlu perbaikan agar aman digunakan.',
                'Taman Kurang Terawat', 'Sukagalih', 'Taman Sukajadi', 'Taman Sukajadi, Jl. Sukajadi',
                StatusLaporan::DIVERIFIKASI, 'Sedang', 9, null],
            ['warga2@urbancare.test', 'Aspal Jl. Diponegoro amblas dekat Gedung Sate',
                'Aspal amblas sepanjang kurang lebih tiga meter dan menggenang saat hujan. Kendaraan harus melambat tiba-tiba.',
                'Jalan Rusak', 'Citarum', 'Jalan Diponegoro', 'Jl. Diponegoro dekat Gedung Sate',
                StatusLaporan::DIVERIFIKASI, 'Tinggi', 11, null],
            ['warga@urbancare.test', 'Atap Halte Tamansari bocor dan kursi patah',
                'Atap halte bocor sehingga penumpang basah saat hujan, dan dua kursi tunggu patah.',
                'Fasilitas Umum Lainnya', 'Tamansari', 'Halte Tamansari', 'Halte Tamansari, Jl. Tamansari',
                StatusLaporan::DITUGASKAN, 'Sedang', 13, null],
            ['warga2@urbancare.test', 'Taman Lansia kurang bersih',
                'Beberapa sampah terlihat berserakan di Taman Lansia pada akhir pekan.',
                'Taman Kurang Terawat', 'Citarum', 'Taman Lansia', 'Taman Lansia, Jl. Cisangkuy',
                StatusLaporan::DITOLAK, null, 14,
                'Laporan tidak termasuk kerusakan fasilitas; kebersihan taman dibersihkan rutin oleh petugas kebersihan.'],
        ];

        foreach ($data as [$email, $judul, $deskripsi, $namaKategori, $namaKelurahan, $namaFasilitas, $alamat, $status, $namaPrioritas, $hariLalu, $alasan]) {
            $pelapor = User::where('email', $email)->firstOrFail();
            $kategori = KategoriMasalah::where('nama_kategori', $namaKategori)->firstOrFail();
            $kelurahan = Wilayah::where('tingkat', Wilayah::TINGKAT_KELURAHAN)
                ->where('nama_wilayah', $namaKelurahan)
                ->firstOrFail();
            $fasilitas = FasilitasKota::where('nama_fasilitas', $namaFasilitas)
                ->where('id_wilayah', $kelurahan->id_wilayah)
                ->first();

            $butuhPenanganan = in_array($status, [StatusLaporan::DIVERIFIKASI, StatusLaporan::DITUGASKAN], true);
            $prioritas = $namaPrioritas ? Prioritas::where('nama_prioritas', $namaPrioritas)->firstOrFail() : null;
            $unit = $butuhPenanganan
                ? UnitPenanganan::where('id_kategori', $kategori->id_kategori)->firstOrFail()
                : null;

            $laporan = Laporan::updateOrCreate(
                ['id_pelapor' => $pelapor->id_user, 'judul' => $judul],
                [
                    'id_kategori' => $kategori->id_kategori,
                    'id_wilayah' => $kelurahan->id_wilayah,
                    'id_fasilitas' => $fasilitas?->id_fasilitas,
                    'id_status' => $status,
                    'id_prioritas' => $butuhPenanganan ? $prioritas?->id_prioritas : null,
                    'id_unit' => $unit?->id_unit,
                    'id_petugas' => $status === StatusLaporan::DITUGASKAN ? $petugas->id_user : null,
                    'deskripsi' => $deskripsi,
                    'alamat_lokasi' => $alamat,
                    'alasan_penolakan' => $alasan,
                ],
            );

            $tanggal = now()->subDays($hariLalu);
            $laporan->forceFill(['created_at' => $tanggal, 'updated_at' => $tanggal])->saveQuietly();
        }
    }
}
