<?php

namespace Tests\Feature;

use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\ProgresPenanganan;
use App\Models\StatusLaporan;
use App\Models\User;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelacakanLaporanWargaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(StatusLaporanSeeder::class);
    }

    public function test_warga_hanya_melihat_daftar_laporan_miliknya_beserta_status_dan_tautan_detail(): void
    {
        $warga = User::factory()->warga()->create();
        $wargaLain = User::factory()->warga()->create();

        $laporanMilikWarga = Laporan::factory()->diproses()->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Jalan Berlubang Depan Puskesmas',
            'alamat_lokasi' => 'Jl. Sudirman No. 12',
        ]);

        ProgresPenanganan::factory()->diproses()->create([
            'id_laporan' => $laporanMilikWarga->id_laporan,
            'id_petugas' => $laporanMilikWarga->id_petugas,
            'catatan' => 'Tim sedang melakukan penambalan awal.',
        ]);

        $laporanWargaLain = Laporan::factory()->diproses()->create([
            'id_pelapor' => $wargaLain->id_user,
            'judul' => 'Lampu Taman Mati Total',
        ]);

        $this->actingAs($warga)
            ->get(route('warga.laporan.index'))
            ->assertOk()
            ->assertSee($laporanMilikWarga->nomor_tiket)
            ->assertSee('Jalan Berlubang Depan Puskesmas')
            ->assertSee('Diproses')
            ->assertSee('1 pembaruan progres')
            ->assertSee(route('warga.laporan.show', $laporanMilikWarga), false)
            ->assertDontSee($laporanWargaLain->nomor_tiket)
            ->assertDontSee('Lampu Taman Mati Total');
    }

    public function test_filter_status_dan_pencarian_kata_kunci_serta_kode_tiket_berfungsi_dan_terjaga_di_paginasi(): void
    {
        $warga = User::factory()->warga()->create();

        $laporanDiproses = Laporan::factory()->diproses()->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Drainase Tersumbat Pasar Baru',
            'alamat_lokasi' => 'Jl. Veteran No. 5',
        ]);

        $laporanSelesai = Laporan::factory()->selesai()->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Halte Rusak Simpang Lima',
            'alamat_lokasi' => 'Jl. Ahmad Yani No. 20',
        ]);

        // Filter berdasarkan status
        $this->actingAs($warga)
            ->get(route('warga.laporan.index', ['status' => StatusLaporan::DIPROSES]))
            ->assertOk()
            ->assertSee('Drainase Tersumbat Pasar Baru')
            ->assertDontSee('Halte Rusak Simpang Lima');

        // Pencarian berdasarkan judul / alamat lokasi
        $this->actingAs($warga)
            ->get(route('warga.laporan.index', ['cari' => 'Ahmad Yani']))
            ->assertOk()
            ->assertSee('Halte Rusak Simpang Lima')
            ->assertDontSee('Drainase Tersumbat Pasar Baru');

        // Pencarian berdasarkan nomor tiket URB-YYYY-XXXX
        $this->actingAs($warga)
            ->get(route('warga.laporan.index', ['cari' => $laporanDiproses->nomor_tiket]))
            ->assertOk()
            ->assertSee('Drainase Tersumbat Pasar Baru')
            ->assertDontSee('Halte Rusak Simpang Lima');

        // Query parameter tetap terjaga saat paginasi (> 10 item)
        Laporan::factory()->diproses()->count(11)->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Laporan Drainase Rutin',
        ]);

        $response = $this->actingAs($warga)
            ->get(route('warga.laporan.index', [
                'status' => StatusLaporan::DIPROSES,
                'cari' => 'Drainase',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('status=' . StatusLaporan::DIPROSES, $response->getContent());
        $this->assertStringContainsString('cari=Drainase', $response->getContent());
        $this->assertStringContainsString('page=2', $response->getContent());
    }

    public function test_halaman_detail_menampilkan_status_foto_awal_dan_riwayat_progres_penanganan_terurut(): void
    {
        $warga = User::factory()->warga()->create();
        $petugas = User::factory()->petugas()->create(['name' => 'Budi Lapangan']);

        $laporan = Laporan::factory()->selesai()->create([
            'id_pelapor' => $warga->id_user,
            'id_petugas' => $petugas->id_user,
            'judul' => 'Pipa Air Bersih Bocor',
            'deskripsi' => 'Air menggenangi bahu jalan sejak pagi.',
            'alamat_lokasi' => 'Jl. Diponegoro No. 88',
        ]);

        $fotoAwal = Lampiran::factory()->create([
            'id_laporan' => $laporan->id_laporan,
            'jenis' => Lampiran::JENIS_KERUSAKAN,
            'file_path' => 'laporan/awal-pipa.jpg',
        ]);

        $progresPertama = ProgresPenanganan::factory()->diproses()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_petugas' => $petugas->id_user,
            'catatan' => 'Petugas tiba di lokasi dan mematikan katup sementara.',
            'created_at' => now()->subHours(2),
        ]);

        $progresKedua = ProgresPenanganan::factory()->selesai()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_petugas' => $petugas->id_user,
            'catatan' => 'Pipa yang bocor sudah diganti dengan sambungan baru.',
            'hasil_penanganan' => 'Aliran air kembali normal dan tidak ada kebocoran.',
            'created_at' => now()->subHour(),
        ]);

        $fotoBukti = Lampiran::factory()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_progres' => $progresKedua->id_progres,
            'jenis' => Lampiran::JENIS_BUKTI,
            'file_path' => 'penanganan/bukti-pipa-selesai.jpg',
        ]);

        $this->actingAs($warga)
            ->get(route('warga.laporan.show', $laporan))
            ->assertOk()
            ->assertSee($laporan->nomor_tiket)
            ->assertSee('Pipa Air Bersih Bocor')
            ->assertSee('Air menggenangi bahu jalan sejak pagi.')
            ->assertSee('Jl. Diponegoro No. 88')
            ->assertSee('Budi Lapangan')
            ->assertSee('Selesai')
            ->assertSee('Menunggu Verifikasi')
            ->assertSee($fotoAwal->url, false)
            ->assertSee($fotoBukti->url, false)
            ->assertSee('Aliran air kembali normal dan tidak ada kebocoran.')
            ->assertSeeInOrder([
                $progresPertama->catatan,
                $progresKedua->catatan,
            ]);
    }

    public function test_halaman_detail_menampilkan_alasan_penolakan_jika_laporan_ditolak(): void
    {
        $warga = User::factory()->warga()->create();
        $laporan = Laporan::factory()->ditolak()->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Laporan Duplikat Lampu Jalan',
            'alasan_penolakan' => 'Laporan duplikat dengan tiket yang sudah ditangani.',
        ]);

        $this->actingAs($warga)
            ->get(route('warga.laporan.show', $laporan))
            ->assertOk()
            ->assertSee('Laporan Ditolak')
            ->assertSee('Laporan duplikat dengan tiket yang sudah ditangani.');
    }

    public function test_warga_tidak_dapat_mengakses_detail_laporan_milik_warga_lain(): void
    {
        $wargaA = User::factory()->warga()->create();
        $wargaB = User::factory()->warga()->create();

        $laporanMilikB = Laporan::factory()->diproses()->create([
            'id_pelapor' => $wargaB->id_user,
        ]);

        $this->actingAs($wargaA)
            ->get(route('warga.laporan.show', $laporanMilikB))
            ->assertForbidden();
    }

    public function test_guest_dan_role_non_warga_ditolak_mengakses_halaman_pelacakan_warga(): void
    {
        $warga = User::factory()->warga()->create();
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();

        $laporan = Laporan::factory()->diproses()->create([
            'id_pelapor' => $warga->id_user,
        ]);

        // Guest diarahkan ke login
        $this->get(route('warga.laporan.index'))->assertRedirect(route('login'));
        $this->get(route('warga.laporan.show', $laporan))->assertRedirect(route('login'));

        // Admin ditolak 403
        $this->actingAs($admin)->get(route('warga.laporan.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('warga.laporan.show', $laporan))->assertForbidden();

        // Petugas ditolak 403
        $this->actingAs($petugas)->get(route('warga.laporan.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('warga.laporan.show', $laporan))->assertForbidden();
    }
}
