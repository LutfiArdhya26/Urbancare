<?php

namespace Tests\Feature;

use App\Models\KategoriMasalah;
use App\Models\Wilayah;
use Database\Seeders\KategoriMasalahSeeder;
use Database\Seeders\WilayahSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WilayahBagianSatuTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_wilayah_menghasilkan_3_kecamatan_dan_6_kelurahan_dengan_induk_benar(): void
    {
        $this->seed(WilayahSeeder::class);

        $this->assertSame(3, Wilayah::kecamatan()->count());
        $this->assertSame(6, Wilayah::query()->kelurahan()->count());

        $coblong = Wilayah::kecamatan()->where('nama_wilayah', 'Coblong')->firstOrFail();
        $this->assertEqualsCanonicalizing(
            ['Dago', 'Lebakgede'],
            $coblong->kelurahan()->pluck('nama_wilayah')->all()
        );

        $dago = Wilayah::query()->kelurahan()->where('nama_wilayah', 'Dago')->firstOrFail();
        $this->assertSame($coblong->id_wilayah, $dago->induk->id_wilayah);
    }

    public function test_seeder_aman_dijalankan_berulang(): void
    {
        $this->seed(WilayahSeeder::class);
        $this->seed(WilayahSeeder::class);
        $this->seed(KategoriMasalahSeeder::class);
        $this->seed(KategoriMasalahSeeder::class);

        $this->assertSame(9, Wilayah::count());
        $this->assertSame(6, KategoriMasalah::count());
    }

    public function test_endpoint_kelurahan_mengembalikan_kelurahan_urut_nama(): void
    {
        $this->seed(WilayahSeeder::class);
        $sukajadi = Wilayah::kecamatan()->where('nama_wilayah', 'Sukajadi')->firstOrFail();

        $this->getJson(route('wilayah.kelurahan', $sukajadi->id_wilayah))
            ->assertOk()
            ->assertExactJson(
                $sukajadi->kelurahan()->orderBy('nama_wilayah')->get(['id_wilayah', 'nama_wilayah'])->toArray()
            )
            ->assertJsonPath('0.nama_wilayah', 'Pasteur')
            ->assertJsonPath('1.nama_wilayah', 'Sukagalih');
    }

    public function test_endpoint_kelurahan_404_untuk_id_kelurahan(): void
    {
        $kelurahan = Wilayah::factory()->kelurahan()->create();

        $this->getJson(route('wilayah.kelurahan', $kelurahan->id_wilayah))->assertNotFound();
    }

    public function test_endpoint_kelurahan_404_untuk_id_tidak_ada(): void
    {
        $this->getJson('/wilayah/99999/kelurahan')->assertNotFound();
    }

    public function test_factory_kelurahan_membuat_induk_bertingkat_kecamatan(): void
    {
        $kelurahan = Wilayah::factory()->kelurahan()->create();

        $this->assertTrue($kelurahan->isKelurahan());
        $this->assertTrue($kelurahan->induk->isKecamatan());
    }

    public function test_factory_kelurahan_memakai_kecamatan_yang_diberikan(): void
    {
        $kecamatan = Wilayah::factory()->create();
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create();

        $this->assertSame($kecamatan->id_wilayah, $kelurahan->id_induk);
    }

    public function test_factory_kategori_masalah_menghasilkan_nama_unik(): void
    {
        $kategori = KategoriMasalah::factory()->count(3)->create();

        $this->assertCount(3, $kategori->pluck('nama_kategori')->unique());
    }
}
