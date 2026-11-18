<?php

namespace Tests\Feature;

use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_status_menghasilkan_enam_status_dan_aman_diulang(): void
    {
        $this->seed(StatusLaporanSeeder::class);
        $this->seed(StatusLaporanSeeder::class);

        $this->assertSame(6, StatusLaporan::count());
        $this->assertSame('Menunggu Verifikasi', StatusLaporan::find(StatusLaporan::MENUNGGU_VERIFIKASI)->nama_status);
        $this->assertSame('Diverifikasi', StatusLaporan::find(StatusLaporan::DIVERIFIKASI)->nama_status);
        $this->assertSame('Ditugaskan', StatusLaporan::find(StatusLaporan::DITUGASKAN)->nama_status);
        $this->assertSame('Diproses', StatusLaporan::find(StatusLaporan::DIPROSES)->nama_status);
        $this->assertSame('Selesai', StatusLaporan::find(StatusLaporan::SELESAI)->nama_status);
        $this->assertSame('Ditolak', StatusLaporan::find(StatusLaporan::DITOLAK)->nama_status);
    }

    public function test_factory_default_menghasilkan_laporan_menunggu_verifikasi(): void
    {
        $laporan = Laporan::factory()->create()->fresh();

        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->id_status);
        $this->assertTrue($laporan->pelapor->isWarga());
        $this->assertTrue($laporan->wilayah->isKelurahan());
        $this->assertNull($laporan->id_prioritas);
        $this->assertNull($laporan->id_unit);
        $this->assertNull($laporan->id_petugas);
        $this->assertNull($laporan->alasan_penolakan);
    }

    public function test_state_factory_mengisi_status_dan_kolom_yang_benar(): void
    {
        $menunggu = Laporan::factory()->menungguVerifikasi()->create();
        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $menunggu->id_status);

        $diverifikasi = Laporan::factory()->diverifikasi()->create();
        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $diverifikasi->id_status);
        $this->assertNotNull($diverifikasi->id_prioritas);
        $this->assertNotNull($diverifikasi->id_unit);
        $this->assertNull($diverifikasi->id_petugas);

        $ditugaskan = Laporan::factory()->ditugaskan()->create();
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $ditugaskan->id_status);
        $this->assertNotNull($ditugaskan->id_prioritas);
        $this->assertNotNull($ditugaskan->id_unit);
        $this->assertTrue($ditugaskan->petugas->isPetugas());

        $diproses = Laporan::factory()->diproses()->create();
        $this->assertSame(StatusLaporan::DIPROSES, (int) $diproses->id_status);
        $this->assertNotNull($diproses->id_petugas);

        $selesai = Laporan::factory()->selesai()->create();
        $this->assertSame(StatusLaporan::SELESAI, (int) $selesai->id_status);
        $this->assertNotNull($selesai->id_petugas);

        $ditolak = Laporan::factory()->ditolak()->create();
        $this->assertSame(StatusLaporan::DITOLAK, (int) $ditolak->id_status);
        $this->assertNotEmpty($ditolak->alasan_penolakan);
    }

    public function test_bisa_diubah_warga_hanya_untuk_menunggu_verifikasi(): void
    {
        $this->assertTrue(Laporan::factory()->menungguVerifikasi()->create()->bisaDiubahWarga());
        $this->assertFalse(Laporan::factory()->diverifikasi()->create()->bisaDiubahWarga());
        $this->assertFalse(Laporan::factory()->ditugaskan()->create()->bisaDiubahWarga());
        $this->assertFalse(Laporan::factory()->diproses()->create()->bisaDiubahWarga());
        $this->assertFalse(Laporan::factory()->selesai()->create()->bisaDiubahWarga());
        $this->assertFalse(Laporan::factory()->ditolak()->create()->bisaDiubahWarga());
    }

    public function test_nomor_tiket_berformat_urb_tahun_empat_digit(): void
    {
        $laporan = Laporan::factory()->create();

        $this->assertSame(
            sprintf('URB-%s-%04d', $laporan->created_at->format('Y'), $laporan->id_laporan),
            $laporan->nomor_tiket
        );
        $this->assertMatchesRegularExpression('/^URB-\d{4}-\d{4}$/', $laporan->nomor_tiket);
    }

    public function test_scope_milik_hanya_mengambil_laporan_pelapor(): void
    {
        $warga = User::factory()->warga()->create();
        Laporan::factory()->count(2)->create(['id_pelapor' => $warga->id_user]);
        Laporan::factory()->create();

        $this->assertSame(2, Laporan::milik($warga)->count());
    }

    public function test_menghapus_laporan_ikut_menghapus_lampiran(): void
    {
        $laporan = Laporan::factory()->create();
        Lampiran::factory()->count(2)->create(['id_laporan' => $laporan->id_laporan]);

        $this->assertSame(2, $laporan->fotoKerusakan()->count());

        $laporan->delete();

        $this->assertSame(0, Lampiran::count());
    }

    public function test_seeder_laporan_contoh_membuat_delapan_laporan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(8, Laporan::count());
        $this->assertSame(4, Laporan::where('id_status', StatusLaporan::MENUNGGU_VERIFIKASI)->count());
        $this->assertSame(2, Laporan::where('id_status', StatusLaporan::DIVERIFIKASI)->count());
        $this->assertSame(1, Laporan::where('id_status', StatusLaporan::DITUGASKAN)->count());
        $this->assertSame(1, Laporan::where('id_status', StatusLaporan::DITOLAK)->count());
        $this->assertSame(0, Lampiran::count());
        $this->assertSame(3, Laporan::whereNotNull('id_unit')->count());
        $this->assertSame(1, Laporan::whereNotNull('id_petugas')->count());
    }
}
