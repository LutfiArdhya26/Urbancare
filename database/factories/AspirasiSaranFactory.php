<?php

namespace Database\Factories;

use App\Models\AspirasiSaran;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AspirasiSaran>
 */
class AspirasiSaranFactory extends Factory
{
    protected $model = AspirasiSaran::class;

    public function definition(): array
    {
        return [
            'id_warga' => User::factory()->warga(),
            'id_wilayah' => Wilayah::factory()->kelurahan(),
            'judul' => fake()->sentence(5),
            'jenis' => fake()->randomElement(AspirasiSaran::DAFTAR_JENIS),
            'isi' => fake()->paragraph(2),
            'status' => AspirasiSaran::STATUS_BARU,
            'tanggapan_admin' => null,
            'id_admin_penanggap' => null,
            'ditanggapi_pada' => null,
        ];
    }

    public function baru(): static
    {
        return $this->state(fn () => [
            'status' => AspirasiSaran::STATUS_BARU,
            'tanggapan_admin' => null,
            'id_admin_penanggap' => null,
            'ditanggapi_pada' => null,
        ]);
    }

    public function ditinjau(): static
    {
        return $this->state(fn () => [
            'status' => AspirasiSaran::STATUS_DITINJAU,
            'tanggapan_admin' => 'Aspirasi sedang ditinjau oleh tim terkait.',
            'id_admin_penanggap' => User::factory()->admin(),
            'ditanggapi_pada' => now(),
        ]);
    }

    public function ditindaklanjuti(): static
    {
        return $this->state(fn () => [
            'status' => AspirasiSaran::STATUS_DITINDAKLANJUTI,
            'tanggapan_admin' => 'Aspirasi sedang ditindaklanjuti dalam rencana kerja dinas.',
            'id_admin_penanggap' => User::factory()->admin(),
            'ditanggapi_pada' => now(),
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'status' => AspirasiSaran::STATUS_SELESAI,
            'tanggapan_admin' => 'Aspirasi telah selesai ditindaklanjuti. Terima kasih atas masukannya.',
            'id_admin_penanggap' => User::factory()->admin(),
            'ditanggapi_pada' => now(),
        ]);
    }
}
