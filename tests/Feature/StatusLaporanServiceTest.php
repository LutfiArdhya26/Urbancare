<?php

namespace Tests\Feature;

use App\Exceptions\TransisiStatusTidakValid;
use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Services\StatusLaporanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatusLaporanServiceTest extends TestCase
{
    use RefreshDatabase;

    private StatusLaporanService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StatusLaporanService;
    }

    public function test_bisa_berpindah_benar_untuk_semua_transisi_yang_diizinkan(): void
    {
        foreach (StatusLaporanService::TRANSISI as $dari => $tujuan) {
            foreach ($tujuan as $ke) {
                $this->assertTrue($this->service->bisaBerpindah($dari, $ke), "{$dari} -> {$ke}");
            }
        }
    }

    public function test_bisa_berpindah_salah_untuk_transisi_lain(): void
    {
        foreach ([[1, 3], [2, 1], [5, 4], [6, 2], [2, 2]] as [$dari, $ke]) {
            $this->assertFalse($this->service->bisaBerpindah($dari, $ke), "{$dari} -> {$ke}");
        }
    }

    public function test_verifikasi_mengubah_status_dan_menyimpan_data(): void
    {
        $laporan = Laporan::factory()->menungguVerifikasi()->create();
        $kategori = KategoriMasalah::factory()->create();
        $prioritas = Prioritas::factory()->create();
        $unit = UnitPenanganan::factory()->create();
        $admin = User::factory()->admin()->create();

        $hasil = $this->service->verifikasi($laporan, $admin, $kategori->id_kategori, $prioritas->id_prioritas, $unit->id_unit);

        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $hasil->id_status);
        $this->assertSame($kategori->id_kategori, (int) $hasil->id_kategori);
        $this->assertSame($prioritas->id_prioritas, (int) $hasil->id_prioritas);
        $this->assertSame($unit->id_unit, (int) $hasil->id_unit);
        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_tolak_mengubah_status_dan_menyimpan_alasan(): void
    {
        $laporan = Laporan::factory()->menungguVerifikasi()->create();
        $admin = User::factory()->admin()->create();

        $hasil = $this->service->tolak($laporan, $admin, 'Laporan duplikat dengan URB-2026-0003.');

        $this->assertSame(StatusLaporan::DITOLAK, (int) $hasil->id_status);
        $this->assertSame('Laporan duplikat dengan URB-2026-0003.', $laporan->fresh()->alasan_penolakan);
    }

    public function test_verifikasi_dan_tolak_pada_status_lain_melempar_exception_tanpa_mengubah_data(): void
    {
        $admin = User::factory()->admin()->create();
        $kategori = KategoriMasalah::factory()->create();
        $prioritas = Prioritas::factory()->create();
        $unit = UnitPenanganan::factory()->create();

        foreach (['diverifikasi', 'ditugaskan', 'ditolak'] as $state) {
            $laporan = Laporan::factory()->{$state}()->create();
            $asli = $laporan->fresh()->getAttributes();

            try {
                $this->service->verifikasi($laporan, $admin, $kategori->id_kategori, $prioritas->id_prioritas, $unit->id_unit);
                $this->fail("verifikasi pada {$state} seharusnya gagal");
            } catch (TransisiStatusTidakValid) {
                $this->assertSame($asli, $laporan->fresh()->getAttributes(), "verifikasi {$state}");
            }

            try {
                $this->service->tolak($laporan, $admin, 'Alasan penolakan yang cukup panjang.');
                $this->fail("tolak pada {$state} seharusnya gagal");
            } catch (TransisiStatusTidakValid) {
                $this->assertSame($asli, $laporan->fresh()->getAttributes(), "tolak {$state}");
            }
        }
    }

    public function test_pesan_exception_memakai_nama_status(): void
    {
        $laporan = Laporan::factory()->ditolak()->create();
        $admin = User::factory()->admin()->create();

        try {
            $this->service->verifikasi($laporan, $admin, 1, 1, 1);
            $this->fail('Exception tidak dilempar');
        } catch (TransisiStatusTidakValid $e) {
            $this->assertStringContainsString('Ditolak', $e->getMessage());
            $this->assertStringContainsString('Diverifikasi', $e->getMessage());
        }
    }
}
