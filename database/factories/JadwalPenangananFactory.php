<?php

namespace Database\Factories;

use App\Models\JadwalPenanganan;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalPenanganan>
 */
class JadwalPenangananFactory extends Factory
{
    protected $model = JadwalPenanganan::class;

    public function definition(): array
    {
        return [
            'id_petugas' => User::factory()->petugas(),
            'id_laporan' => fn (array $attributes) => Laporan::factory()->ditugaskan()->create([
                'id_petugas' => $attributes['id_petugas'],
            ])->id_laporan,
            'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
            'waktu_mulai' => '09:00',
            'estimasi_selesai' => now()->addDays(3)->toDateString(),
            'rencana_tindakan' => 'Rencana penanganan teknis lapangan: '.fake()->sentence(10),
            'status' => JadwalPenanganan::STATUS_TERJADWAL,
        ];
    }

    public function terjadwal(): static
    {
        return $this->state(fn () => ['status' => JadwalPenanganan::STATUS_TERJADWAL]);
    }

    public function dikerjakan(): static
    {
        return $this->state(fn () => ['status' => JadwalPenanganan::STATUS_DIKERJAKAN]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => ['status' => JadwalPenanganan::STATUS_SELESAI]);
    }

    public function ditunda(): static
    {
        return $this->state(fn () => ['status' => JadwalPenanganan::STATUS_DITUNDA]);
    }
}
