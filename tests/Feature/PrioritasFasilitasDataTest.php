<?php

namespace Tests\Feature;

use App\Models\FasilitasKota;
use App\Models\Prioritas;
use App\Models\Wilayah;
use Database\Seeders\FasilitasKotaSeeder;
use Database\Seeders\PrioritasSeeder;
use Database\Seeders\WilayahSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrioritasFasilitasDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_prioritas_menghasilkan_tiga_data_dan_aman_diulang(): void
    {
        $this->seed(PrioritasSeeder::class);
        $this->seed(PrioritasSeeder::class);

        $this->assertSame(3, Prioritas::count());
        $this->assertEqualsCanonicalizing(
            ['Rendah', 'Sedang', 'Tinggi'],
            Prioritas::pluck('nama_prioritas')->all()
        );
    }

    public function test_seeder_fasilitas_menghasilkan_delapan_data_di_kelurahan(): void
    {
        $this->seed(WilayahSeeder::class);
        $this->seed(FasilitasKotaSeeder::class);
        $this->seed(FasilitasKotaSeeder::class);

        $this->assertSame(8, FasilitasKota::count());

        foreach (FasilitasKota::with('wilayah')->get() as $fasilitas) {
            $this->assertSame(Wilayah::TINGKAT_KELURAHAN, $fasilitas->wilayah->tingkat);
            $this->assertContains($fasilitas->jenis, FasilitasKota::DAFTAR_JENIS);
        }
    }

    public function test_factory_menghasilkan_data_valid(): void
    {
        $prioritas = Prioritas::factory()->create();
        $fasilitas = FasilitasKota::factory()->create();

        $this->assertDatabaseHas('prioritas', ['id_prioritas' => $prioritas->id_prioritas]);
        $this->assertDatabaseHas('fasilitas_kota', ['id_fasilitas' => $fasilitas->id_fasilitas]);
        $this->assertTrue($fasilitas->wilayah->isKelurahan());
        $this->assertContains($fasilitas->jenis, FasilitasKota::DAFTAR_JENIS);
    }
}
