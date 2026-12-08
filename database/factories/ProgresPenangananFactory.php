<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\ProgresPenanganan;
use App\Models\StatusLaporan;
use App\Models\User;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgresPenanganan>
 */
class ProgresPenangananFactory extends Factory
{
    protected $model = ProgresPenanganan::class;

    public function configure(): static
    {
        return $this->afterMaking(function () {
            (new StatusLaporanSeeder)->run();
        });
    }

    public function definition(): array
    {
        return [
            'id_laporan' => Laporan::factory()->diproses(),
            'id_petugas' => User::factory()->petugas(),
            'id_status' => StatusLaporan::DIPROSES,
            'catatan' => fake()->sentence(),
            'hasil_penanganan' => null,
        ];
    }

    public function diproses(): static
    {
        return $this->state(fn () => [
            'id_status' => StatusLaporan::DIPROSES,
            'hasil_penanganan' => null,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'id_status' => StatusLaporan::SELESAI,
            'hasil_penanganan' => fake()->paragraph(),
        ]);
    }
}
