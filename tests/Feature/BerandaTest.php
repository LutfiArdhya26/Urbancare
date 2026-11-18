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
        // Ambil satu tombol beranda yang route-nya belum terdaftar, supaya test tidak
        // bergantung pada nama route tetap dan tidak pecah saat fitur baru selesai.
        $tombol = [
            ['label' => 'Buat Laporan', 'route' => 'warga.laporan.create'],
            ['label' => 'Lacak Laporan', 'route' => 'warga.lacak'],
        ];

        $butir = collect($tombol)->first(fn ($item) => ! Route::has($item['route']));

        if ($butir === null) {
            $this->markTestSkipped('Semua route tombol beranda sudah terdaftar.');
        }

        $urlUji = '/uji-beranda/'.str_replace('.', '-', $butir['route']);

        $this->get('/')
            ->assertSee($butir['label'])
            ->assertSee('Segera')
            ->assertDontSee('href="'.url($urlUji).'"', false);

        Route::middleware('web')->get($urlUji, fn () => 'ok')->name($butir['route']);
        Route::getRoutes()->refreshNameLookups();

        $this->get('/')->assertSee('href="'.url($urlUji).'"', false);
    }

    public function test_pesan_cadangan_jika_kategori_kosong(): void
    {
        $this->get('/')->assertOk()->assertSee('Kategori belum tersedia.');
    }
}
