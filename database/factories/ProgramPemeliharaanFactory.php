<?php

namespace Database\Factories;

use App\Models\FasilitasKota;
use App\Models\ProgramPemeliharaan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramPemeliharaan>
 */
class ProgramPemeliharaanFactory extends Factory
{
    protected $model = ProgramPemeliharaan::class;

    public function definition(): array
    {
        $mulai = now()->addDays(fake()->numberBetween(1, 14))->toDateString();
        $selesai = now()->addDays(fake()->numberBetween(15, 30))->toDateString();

        return [
            'nama_program' => 'Pemeliharaan '.fake()->words(3, true),
            'deskripsi' => fake()->paragraph(2),
            'id_wilayah' => Wilayah::factory()->kelurahan(),
            'id_fasilitas' => FasilitasKota::factory(),
            'id_unit' => UnitPenanganan::factory(),
            'id_admin' => User::factory()->admin(),
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'status' => ProgramPemeliharaan::STATUS_TERJADWAL,
        ];
    }

    public function terjadwal(): static
    {
        return $this->state(fn () => ['status' => ProgramPemeliharaan::STATUS_TERJADWAL]);
    }

    public function berjalan(): static
    {
        return $this->state(fn () => ['status' => ProgramPemeliharaan::STATUS_BERJALAN]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => ['status' => ProgramPemeliharaan::STATUS_SELESAI]);
    }

    public function ditunda(): static
    {
        return $this->state(fn () => ['status' => ProgramPemeliharaan::STATUS_DITUNDA]);
    }
}
