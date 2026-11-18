<?php

namespace Database\Factories;

use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laporan>
 */
class LaporanFactory extends Factory
{
    protected $model = Laporan::class;

    public function configure(): static
    {
        // Pastikan baris status_laporan ada sebelum laporan disimpan.
        return $this->afterMaking(function () {
            (new StatusLaporanSeeder)->run();
        });
    }

    public function definition(): array
    {
        return [
            'id_pelapor' => User::factory()->warga(),
            'id_kategori' => KategoriMasalah::factory(),
            'id_wilayah' => Wilayah::factory()->kelurahan(),
            'id_fasilitas' => null,
            'id_status' => StatusLaporan::MENUNGGU_VERIFIKASI,
            'judul' => fake()->sentence(6),
            'deskripsi' => fake()->paragraph(2),
            'alamat_lokasi' => fake()->streetAddress(),
        ];
    }

    public function menungguVerifikasi(): static
    {
        return $this->state(fn () => ['id_status' => StatusLaporan::MENUNGGU_VERIFIKASI]);
    }

    public function diverifikasi(): static
    {
        return $this->state(fn () => [
            'id_status' => StatusLaporan::DIVERIFIKASI,
            'id_prioritas' => Prioritas::factory(),
            'id_unit' => UnitPenanganan::factory(),
        ]);
    }

    public function ditugaskan(): static
    {
        return $this->diverifikasi()->state(fn () => [
            'id_status' => StatusLaporan::DITUGASKAN,
            'id_petugas' => User::factory()->petugas(),
        ]);
    }

    public function diproses(): static
    {
        return $this->ditugaskan()->state(fn () => ['id_status' => StatusLaporan::DIPROSES]);
    }

    public function selesai(): static
    {
        return $this->ditugaskan()->state(fn () => ['id_status' => StatusLaporan::SELESAI]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => [
            'id_status' => StatusLaporan::DITOLAK,
            'alasan_penolakan' => fake()->sentence(),
        ]);
    }
}
