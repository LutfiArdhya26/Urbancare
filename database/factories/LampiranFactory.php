<?php

namespace Database\Factories;

use App\Models\Lampiran;
use App\Models\Laporan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lampiran>
 */
class LampiranFactory extends Factory
{
    protected $model = Lampiran::class;

    public function definition(): array
    {
        return [
            'id_laporan' => Laporan::factory(),
            'jenis' => Lampiran::JENIS_KERUSAKAN,
            'file_path' => 'laporan/contoh.jpg',
        ];
    }

    public function buktiPenanganan(): static
    {
        return $this->state(fn () => [
            'jenis' => Lampiran::JENIS_BUKTI,
            'file_path' => 'penanganan/contoh.jpg',
        ]);
    }
}
