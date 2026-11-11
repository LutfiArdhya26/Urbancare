<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\KategoriMasalahSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_beranda_dengan_tombol_masuk_daftar_dan_kategori(): void
    {
        $this->seed(KategoriMasalahSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Laporkan Kerusakan Fasilitas Kota dengan Mudah')
            ->assertSee('Masuk')
            ->assertSee('Daftar')
            ->assertSee('Jalan Rusak')
            ->assertSee('Lampu Penerangan Mati')
            ->assertSee('Fasilitas Umum Lainnya')
            ->assertDontSee('Halo,');
    }

    public function test_warga_login_melihat_sapaan_dan_tombol_keluar(): void
    {
        $warga = User::factory()->warga()->create(['name' => 'Siti Warga']);

        $this->actingAs($warga)->get('/')
            ->assertOk()
            ->assertSee('Halo, Siti Warga')
            ->assertSee('Keluar');
    }

    public function test_admin_dan_petugas_diarahkan_ke_dashboard_masing_masing(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/')->assertRedirect('/admin/dashboard');
        $this->actingAs(User::factory()->petugas()->create())->get('/')->assertRedirect('/petugas/dashboard');
    }

    public function test_tombol_belum_tersedia_berlabel_segera_lalu_menjadi_link(): void
    {
        $this->get('/')
            ->assertSee('Buat Laporan')
            ->assertSee('Lacak Laporan')
            ->assertSee('Segera')
            ->assertDontSee('href="'.url('/laporan-uji').'"', false);

        Route::middleware('web')->get('/laporan-uji', fn () => 'ok')->name('warga.laporan.create');
        Route::getRoutes()->refreshNameLookups();

        $this->get('/')->assertSee('href="'.url('/laporan-uji').'"', false);
    }

    public function test_pesan_cadangan_jika_kategori_kosong(): void
    {
        $this->get('/')->assertOk()->assertSee('Kategori belum tersedia.');
    }
}
