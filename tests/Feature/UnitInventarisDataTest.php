<?php

namespace Tests\Feature;

use App\Models\InventarisMaterial;
use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use Database\Seeders\InventarisMaterialSeeder;
use Database\Seeders\KategoriMasalahSeeder;
use Database\Seeders\MaterialSeeder;
use Database\Seeders\UnitPenangananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitInventarisDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_unit_menghasilkan_enam_unit_dengan_kategori_benar_dan_aman_diulang(): void
    {
        $this->seed(KategoriMasalahSeeder::class);
        $this->seed(UnitPenangananSeeder::class);
        $this->seed(UnitPenangananSeeder::class);

        $this->assertSame(12, UnitPenanganan::count());

        $harapan = [
            'Dinas Pekerjaan Umum dan Penataan Ruang (PUPR)' => 'Jalan Rusak',
            'Dinas PUPR — Bidang Trotoar' => 'Trotoar Bermasalah',
            'Dinas PUPR — Bidang Drainase' => 'Drainase Bermasalah',
            'Dinas Perhubungan' => 'Lampu Penerangan Mati',
            'Dinas Lingkungan Hidup dan Pertamanan' => 'Taman Kurang Terawat',
            'UPT Fasilitas Umum' => 'Fasilitas Umum Lainnya',
        ];

        foreach ($harapan as $namaUnit => $namaKategori) {
            $unit = UnitPenanganan::with('kategori')->where('nama_unit', $namaUnit)->firstOrFail();
            $this->assertSame($namaKategori, $unit->kategori->nama_kategori);
        }

        $this->assertSame('022-7207111', UnitPenanganan::where('nama_unit', 'like', 'Dinas Pekerjaan Umum%')->value('kontak'));
    }

    public function test_seeder_inventaris_menghasilkan_lima_material_dan_stok_menipis(): void
    {
        $this->seed(InventarisMaterialSeeder::class);
        $this->seed(InventarisMaterialSeeder::class);

        $this->assertSame(5, InventarisMaterial::count());

        $this->assertTrue(InventarisMaterial::where('nama_material', 'Lampu LED PJU 90W')->first()->stokMenipis());
        $this->assertTrue(InventarisMaterial::where('nama_material', 'Bibit Tanaman Hias')->first()->stokMenipis());
        $this->assertFalse(InventarisMaterial::where('nama_material', 'Aspal Hotmix')->first()->stokMenipis());
    }

    public function test_material_seeder_menghasilkan_dua_belas_material_dan_aman_diulang(): void
    {
        $this->seed(MaterialSeeder::class);
        $this->seed(MaterialSeeder::class);

        $this->assertSame(12, InventarisMaterial::count());
        $this->assertSame(2, InventarisMaterial::where('stok', 0)->count());
    }

    public function test_batas_stok_menipis_adalah_lima_atau_kurang(): void
    {
        $this->assertTrue(InventarisMaterial::factory()->make(['stok' => 0])->stokMenipis());
        $this->assertTrue(InventarisMaterial::factory()->make(['stok' => 5])->stokMenipis());
        $this->assertFalse(InventarisMaterial::factory()->make(['stok' => 6])->stokMenipis());
    }

    public function test_factory_menghasilkan_data_valid(): void
    {
        $unit = UnitPenanganan::factory()->create();
        $material = InventarisMaterial::factory()->create();

        $this->assertDatabaseHas('unit_penanganan', ['id_unit' => $unit->id_unit]);
        $this->assertInstanceOf(KategoriMasalah::class, $unit->kategori);
        $this->assertDatabaseHas('inventaris_material', ['id_material' => $material->id_material]);
        $this->assertIsInt($material->stok);
    }
}
