<?php

namespace Tests\Feature;

use App\Exceptions\TransisiStatusTidakValid;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\User;
use App\Services\StatusLaporanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PenugasanTest extends TestCase
{
    use RefreshDatabase;

    private StatusLaporanService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StatusLaporanService;
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function buatServiceMata(): object
    {
        return new class extends StatusLaporanService
        {
            public array $riwayat = [];

            public array $notifikasi = [];

            protected function catatRiwayat(Laporan $laporan, User $oleh, int $idStatus, ?string $catatan): void
            {
                $this->riwayat[] = [
                    'id_laporan' => $laporan->id_laporan,
                    'id_oleh' => $oleh->id_user,
                    'id_status' => $idStatus,
                    'catatan' => $catatan,
                ];
            }

            protected function kirimNotifikasi(Laporan $laporan, int $idStatus): void
            {
                $this->notifikasi[] = [
                    'id_laporan' => $laporan->id_laporan,
                    'id_status' => $idStatus,
                ];
            }
        };
    }

    // ---- Service ----

    public function test_service_tugaskan_pada_laporan_diverifikasi_mengubah_status_dan_petugas(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $admin = $this->admin();
        $petugas = User::factory()->petugas()->create(['name' => 'Andi Setiawan']);

        $serviceMata = $this->buatServiceMata();
        $hasil = $serviceMata->tugaskan($laporan, $admin, $petugas);

        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $hasil->id_status);
        $this->assertSame($petugas->id_user, (int) $hasil->id_petugas);
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $laporan->fresh()->id_status);
        $this->assertSame($petugas->id_user, (int) $laporan->fresh()->id_petugas);

        $this->assertCount(1, $serviceMata->riwayat);
        $this->assertSame('Ditugaskan kepada Andi Setiawan', $serviceMata->riwayat[0]['catatan']);
        $this->assertCount(1, $serviceMata->notifikasi);
        $this->assertSame(StatusLaporan::DITUGASKAN, $serviceMata->notifikasi[0]['id_status']);
    }

    public function test_service_tugaskan_pada_laporan_ditugaskan_dengan_petugas_lain_mengganti_petugas(): void
    {
        $petugasLama = User::factory()->petugas()->create(['name' => 'Petugas Lama']);
        $petugasBaru = User::factory()->petugas()->create(['name' => 'Petugas Baru']);
        $laporan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugasLama->id_user]);
        $admin = $this->admin();

        $serviceMata = $this->buatServiceMata();
        $hasil = $serviceMata->tugaskan($laporan, $admin, $petugasBaru);

        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $hasil->id_status);
        $this->assertSame($petugasBaru->id_user, (int) $hasil->id_petugas);
        $this->assertSame($petugasBaru->id_user, (int) $laporan->fresh()->id_petugas);

        $this->assertCount(1, $serviceMata->riwayat);
        $this->assertSame(StatusLaporan::DITUGASKAN, $serviceMata->riwayat[0]['id_status']);
        $this->assertSame('Petugas diganti menjadi Petugas Baru', $serviceMata->riwayat[0]['catatan']);
        $this->assertCount(1, $serviceMata->notifikasi);
        $this->assertSame(StatusLaporan::DITUGASKAN, $serviceMata->notifikasi[0]['id_status']);
    }

    public function test_service_tugaskan_dengan_petugas_sama_tidak_mengubah_data_atau_mencatat_riwayat(): void
    {
        $petugas = User::factory()->petugas()->create();
        $laporan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugas->id_user]);
        $admin = $this->admin();

        $serviceMata = $this->buatServiceMata();
        $hasil = $serviceMata->tugaskan($laporan, $admin, $petugas);

        $this->assertSame($petugas->id_user, (int) $hasil->id_petugas);
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $hasil->id_status);
        $this->assertCount(0, $serviceMata->riwayat);
        $this->assertCount(0, $serviceMata->notifikasi);
    }

    public function test_service_tugaskan_pada_status_selain_diverifikasi_dan_ditugaskan_melempar_exception(): void
    {
        $admin = $this->admin();
        $petugas = User::factory()->petugas()->create();

        foreach (['menungguVerifikasi', 'diproses', 'selesai', 'ditolak'] as $state) {
            $laporan = Laporan::factory()->{$state}()->create();
            $asli = $laporan->fresh()->getAttributes();

            try {
                $this->service->tugaskan($laporan, $admin, $petugas);
                $this->fail("tugaskan pada {$state} seharusnya melempar TransisiStatusTidakValid.");
            } catch (TransisiStatusTidakValid) {
                $this->assertSame($asli, $laporan->fresh()->getAttributes(), $state);
            }
        }
    }

    public function test_service_tugaskan_dengan_user_warga_melempar_invalid_argument_exception(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $admin = $this->admin();
        $warga = User::factory()->warga()->create();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Pengguna yang dipilih bukan petugas.');

        $this->service->tugaskan($laporan, $admin, $warga);
    }

    // ---- Daftar & Pencarian ----

    public function test_daftar_tab_belum_dan_sudah_ditugaskan_serta_urutan_prioritas(): void
    {
        $tinggi = Prioritas::factory()->create(['nama_prioritas' => 'Tinggi']);
        $sedang = Prioritas::factory()->create(['nama_prioritas' => 'Sedang']);
        $rendah = Prioritas::factory()->create(['nama_prioritas' => 'Rendah']);

        Laporan::factory()->diverifikasi()->create([
            'judul' => 'Prioritas Rendah Lama',
            'id_prioritas' => $rendah->id_prioritas,
            'created_at' => now()->subDays(5),
        ]);
        Laporan::factory()->diverifikasi()->create([
            'judul' => 'Prioritas Tinggi Baru',
            'id_prioritas' => $tinggi->id_prioritas,
            'created_at' => now()->subDay(),
        ]);
        Laporan::factory()->diverifikasi()->create([
            'judul' => 'Prioritas Tinggi Lama',
            'id_prioritas' => $tinggi->id_prioritas,
            'created_at' => now()->subDays(3),
        ]);
        Laporan::factory()->diverifikasi()->create([
            'judul' => 'Prioritas Sedang',
            'id_prioritas' => $sedang->id_prioritas,
            'created_at' => now()->subDays(2),
        ]);

        Laporan::factory()->ditugaskan()->create(['judul' => 'Laporan Sudah Ditugaskan']);
        Laporan::factory()->menungguVerifikasi()->create(['judul' => 'Laporan Menunggu']);
        Laporan::factory()->diproses()->create(['judul' => 'Laporan Diproses']);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.penugasan.index'))
            ->assertOk()
            ->assertSeeInOrder([
                'Prioritas Tinggi Lama',
                'Prioritas Tinggi Baru',
                'Prioritas Sedang',
                'Prioritas Rendah Lama',
            ])
            ->assertDontSee('Laporan Sudah Ditugaskan')
            ->assertDontSee('Laporan Menunggu')
            ->assertDontSee('Laporan Diproses');

        $this->actingAs($admin)
            ->get(route('admin.penugasan.index', ['tab' => 'sudah']))
            ->assertOk()
            ->assertSee('Laporan Sudah Ditugaskan')
            ->assertDontSee('Prioritas Tinggi Lama')
            ->assertDontSee('Laporan Diproses');
    }

    public function test_daftar_pencarian_judul_dan_nomor_tiket(): void
    {
        $alpha = Laporan::factory()->diverifikasi()->create(['judul' => 'Lampu taman padam']);
        Laporan::factory()->diverifikasi()->create(['judul' => 'Trotoar ambles']);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.penugasan.index', ['cari' => 'ambles']))
            ->assertOk()
            ->assertSee('Trotoar ambles')
            ->assertDontSee('Lampu taman padam');

        $this->actingAs($admin)
            ->get(route('admin.penugasan.index', ['cari' => $alpha->nomor_tiket]))
            ->assertOk()
            ->assertSee('Lampu taman padam')
            ->assertDontSee('Trotoar ambles');
    }

    // ---- Form & Hitung Tugas Aktif ----

    public function test_form_menampilkan_hanya_petugas_dan_jumlah_tugas_aktif_yang_benar(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $admin = $this->admin();
        User::factory()->warga()->create(['name' => 'Budi Warga']);
        $petugasA = User::factory()->petugas()->create(['name' => 'Andi Petugas']);
        $petugasB = User::factory()->petugas()->create(['name' => 'Citra Petugas']);

        // Petugas A: 1 ditugaskan + 1 diproses = 2 aktif; selesai & ditolak tidak dihitung
        Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugasA->id_user]);
        Laporan::factory()->diproses()->create(['id_petugas' => $petugasA->id_user]);
        Laporan::factory()->selesai()->create(['id_petugas' => $petugasA->id_user]);

        $this->actingAs($admin)
            ->get(route('admin.penugasan.show', $laporan))
            ->assertOk()
            ->assertSee('Andi Petugas — 2 tugas aktif')
            ->assertSee('Citra Petugas — 0 tugas aktif')
            ->assertDontSee('Budi Warga')
            ->assertDontSee($admin->name.' —');
    }

    // ---- Simpan Penugasan & Ganti Petugas ----

    public function test_tugaskan_lewat_http_berhasil(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $petugas = User::factory()->petugas()->create(['name' => 'Andi Setiawan']);

        $this->actingAs($this->admin())
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugas->id_user])
            ->assertRedirect(route('admin.penugasan.index'))
            ->assertSessionHas('sukses', "Laporan {$laporan->nomor_tiket} ditugaskan kepada Andi Setiawan.");

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $laporan->id_status);
        $this->assertSame($petugas->id_user, (int) $laporan->id_petugas);
    }

    public function test_tugaskan_tanpa_petugas_ditolak_validasi(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();

        $this->actingAs($this->admin())
            ->from(route('admin.penugasan.show', $laporan))
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => ''])
            ->assertRedirect(route('admin.penugasan.show', $laporan))
            ->assertSessionHasErrors(['id_petugas' => 'Petugas wajib dipilih.']);

        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_tugaskan_dengan_petugas_warga_ditolak_validasi(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $warga = User::factory()->warga()->create();

        $this->actingAs($this->admin())
            ->from(route('admin.penugasan.show', $laporan))
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $warga->id_user])
            ->assertRedirect(route('admin.penugasan.show', $laporan))
            ->assertSessionHasErrors(['id_petugas' => 'Pengguna yang dipilih bukan petugas.']);

        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_mengganti_petugas_saat_ditugaskan_berhasil(): void
    {
        $petugasLama = User::factory()->petugas()->create(['name' => 'Petugas Lama']);
        $petugasBaru = User::factory()->petugas()->create(['name' => 'Petugas Baru']);
        $laporan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugasLama->id_user]);

        $this->actingAs($this->admin())
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugasBaru->id_user])
            ->assertRedirect(route('admin.penugasan.index'))
            ->assertSessionHas('sukses', "Petugas laporan {$laporan->nomor_tiket} diganti menjadi Petugas Baru.");

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $laporan->id_status);
        $this->assertSame($petugasBaru->id_user, (int) $laporan->id_petugas);
    }

    public function test_mengganti_petugas_dengan_petugas_yang_sama_menampilkan_pesan_tanpa_riwayat_dan_notifikasi(): void
    {
        $petugas = User::factory()->petugas()->create(['name' => 'Andi Setiawan']);
        $laporan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugas->id_user]);

        $serviceMata = $this->buatServiceMata();
        $this->app->instance(StatusLaporanService::class, $serviceMata);

        $this->actingAs($this->admin())
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugas->id_user])
            ->assertRedirect(route('admin.penugasan.show', $laporan))
            ->assertSessionHas('sukses', 'Laporan ini sudah ditugaskan kepada petugas tersebut.');

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DITUGASKAN, (int) $laporan->id_status);
        $this->assertSame($petugas->id_user, (int) $laporan->id_petugas);
        $this->assertCount(0, $serviceMata->riwayat);
        $this->assertCount(0, $serviceMata->notifikasi);
    }

    public function test_mengganti_petugas_saat_diproses_menghasilkan_flash_gagal_dan_show_tanpa_form(): void
    {
        $petugasLama = User::factory()->petugas()->create();
        $petugasBaru = User::factory()->petugas()->create();
        $laporan = Laporan::factory()->diproses()->create(['id_petugas' => $petugasLama->id_user]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.penugasan.show', $laporan))
            ->assertOk()
            ->assertSee('sehingga tidak dapat ditugaskan atau diganti petugasnya.')
            ->assertDontSee('name="id_petugas"', false);

        $this->actingAs($admin)
            ->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugasBaru->id_user])
            ->assertRedirect(route('admin.penugasan.show', $laporan))
            ->assertSessionHas('gagal');

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DIPROSES, (int) $laporan->id_status);
        $this->assertSame($petugasLama->id_user, (int) $laporan->id_petugas);
    }

    // ---- Otorisasi & Sidebar ----

    public function test_warga_dan_petugas_mendapat_403_dan_tamu_diarahkan_ke_login(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $petugas = User::factory()->petugas()->create();

        $this->get(route('admin.penugasan.index'))->assertRedirect(route('login'));
        $this->get(route('admin.penugasan.show', $laporan))->assertRedirect(route('login'));
        $this->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugas->id_user])
            ->assertRedirect(route('login'));

        foreach ([User::factory()->warga()->create(), $petugas] as $user) {
            $this->actingAs($user)->get(route('admin.penugasan.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.penugasan.show', $laporan))->assertForbidden();
            $this->actingAs($user)->post(route('admin.penugasan.simpan', $laporan), ['id_petugas' => $petugas->id_user])
                ->assertForbidden();
        }
    }

    public function test_menu_penugasan_aktif_di_sidebar_admin(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('admin.penugasan.index').'"', false);
    }
}
