<?php

namespace Database\Factories;

use App\Models\Laporan;
use App\Models\UlasanPenanganan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UlasanPenanganan>
 */
class UlasanPenangananFactory extends Factory
{
    protected $model = UlasanPenanganan::class;

    public function definition(): array
    {
        return [
            'id_laporan' => Laporan::factory()->selesai(),
            'id_warga' => User::factory()->warga(),
            'rating' => fake()->numberBetween(1, 5),
            'komentar' => fake()->sentence(10),
        ];
    }
}
