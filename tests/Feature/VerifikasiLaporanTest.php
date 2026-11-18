<?php

namespace Tests\Feature;

use App\Models\KategoriMasalah;
use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\Prioritas;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VerifikasiLaporanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function dataTerima(array $ubah = []): array
    {
        return array_merge([
            'id_kategori' => KategoriMasalah::factory()->create()->id_kategori,
            'id_prioritas' => Prioritas::factory()->create()->id_prioritas,
            'id_unit' => UnitPenanganan::factory()->create()->id_unit,
        ], $ubah);
    }

    // ---- Daftar ----

    public function test_daftar_hanya_menampilkan_menunggu_verifikasi_terlama_dulu(): void
    {
        Laporan::factory()->create(['judul' => 'Laporan Baru', 'created_at' => now()->subDay()]);
        Laporan::factory()->create(['judul' => 'Laporan Lama', 'created_at' => now()->subDays(5)]);
        Laporan::factory()->diverifikasi()->create(['judul' => 'Sudah Diverifikasi']);
        Laporan::factory()->ditolak()->create(['judul' => 'Sudah Ditolak']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.index'))
            ->assertOk()
            ->assertSeeInOrder(['Laporan Lama', 'Laporan Baru'])
            ->assertDontSee('Sudah Diverifikasi')
            ->assertDontSee('Sudah Ditolak');
    }

    public function test_daftar_kosong_menampilkan_pesan(): void
    {
        $this->actingAs($this->admin())->get(route('admin.verifikasi.index'))
            ->assertOk()->assertSee('Tidak ada laporan yang menunggu verifikasi.');
    }

    public function test_pencarian_judul(): void
    {
        Laporan::factory()->create(['judul' => 'Lampu jalan mati']);
        Laporan::factory()->create(['judul' => 'Selokan tersumbat']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.index', ['cari' => 'selokan']))
            ->assertOk()->assertSee('Selokan tersumbat')->assertDontSee('Lampu jalan mati');
    }

    public function test_pencarian_nomor_tiket(): void
    {
        $a = Laporan::factory()->create(['judul' => 'Laporan Alpha']);
        Laporan::factory()->create(['judul' => 'Laporan Beta']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.index', ['cari' => $a->nomor_tiket]))
            ->assertOk()->assertSee('Laporan Alpha')->assertDontSee('Laporan Beta');
    }

    public function test_filter_kategori(): void
    {
        $kategori = KategoriMasalah::factory()->create();
        Laporan::factory()->create(['judul' => 'Dalam Kategori', 'id_kategori' => $kategori->id_kategori]);
        Laporan::factory()->create(['judul' => 'Luar Kategori']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.index', ['kategori' => $kategori->id_kategori]))
            ->assertOk()->assertSee('Dalam Kategori')->assertDontSee('Luar Kategori');
    }

    public function test_filter_kecamatan(): void
    {
        $kecamatan = Wilayah::factory()->create();
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create();
        Laporan::factory()->create(['judul' => 'Dalam Kecamatan', 'id_wilayah' => $kelurahan->id_wilayah]);
        Laporan::factory()->create(['judul' => 'Luar Kecamatan']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.index', ['kecamatan' => $kecamatan->id_wilayah]))
            ->assertOk()->assertSee('Dalam Kecamatan')->assertDontSee('Luar Kecamatan');
    }

    // ---- Detail ----

    public function test_detail_menampilkan_data_dan_pelapor(): void
    {
        Storage::fake('public');
        $pelapor = User::factory()->warga()->create(['name' => 'Budi Pelapor']);
        $laporan = Laporan::factory()->create([
            'id_pelapor' => $pelapor->id_user,
            'judul' => 'Jalan Berlubang Besar',
            'latitude' => -6.9175,
            'longitude' => 107.6191,
        ]);

        $file = UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg');
        $path = $file->store('laporan', 'public');
        Lampiran::factory()->create(['id_laporan' => $laporan->id_laporan, 'file_path' => $path]);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.show', $laporan))
            ->assertOk()
            ->assertSee('Jalan Berlubang Besar')
            ->assertSee('Budi Pelapor')
            ->assertSee($laporan->nomor_tiket)
            ->assertSee('Buka di Google Maps')
            ->assertSee(Storage::disk('public')->url($path), false)
            ->assertSee('Terima Laporan');
    }

    public function test_detail_laporan_ditolak_menampilkan_info_dan_alasan(): void
    {
        $laporan = Laporan::factory()->ditolak()->create(['alasan_penolakan' => 'Duplikat dengan laporan lain']);

        $this->actingAs($this->admin())->get(route('admin.verifikasi.show', $laporan))
            ->assertOk()
            ->assertSee('Laporan ini sudah berstatus')
            ->assertSee('Duplikat dengan laporan lain')
            ->assertDontSee('Terima Laporan');
    }

    // ---- Terima ----

    public function test_terima_mengubah_status_dan_menyimpan_data(): void
    {
        $laporan = Laporan::factory()->create();
        $data = $this->dataTerima();

        $this->actingAs($this->admin())
            ->post(route('admin.verifikasi.terima', $laporan), $data)
            ->assertRedirect(route('admin.verifikasi.index'))
            ->assertSessionHas('sukses', "Laporan {$laporan->nomor_tiket} berhasil diverifikasi.");

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DIVERIFIKASI, (int) $laporan->id_status);
        $this->assertSame($data['id_kategori'], (int) $laporan->id_kategori);
        $this->assertSame($data['id_prioritas'], (int) $laporan->id_prioritas);
        $this->assertSame($data['id_unit'], (int) $laporan->id_unit);
    }

    public function test_terima_tanpa_prioritas_ditolak_validasi(): void
    {
        $laporan = Laporan::factory()->create();

        $this->actingAs($this->admin())
            ->from(route('admin.verifikasi.show', $laporan))
            ->post(route('admin.verifikasi.terima', $laporan), $this->dataTerima(['id_prioritas' => '']))
            ->assertRedirect(route('admin.verifikasi.show', $laporan))
            ->assertSessionHasErrors(['id_prioritas' => 'Prioritas wajib dipilih sebelum laporan diverifikasi.']);

        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_terima_tanpa_unit_ditolak_validasi(): void
    {
        $laporan = Laporan::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.verifikasi.terima', $laporan), $this->dataTerima(['id_unit' => '']))
            ->assertSessionHasErrors('id_unit');

        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_terima_laporan_yang_sudah_diverifikasi_menghasilkan_flash_gagal(): void
    {
        $laporan = Laporan::factory()->diverifikasi()->create();
        $asli = $laporan->fresh()->getAttributes();

        $this->actingAs($this->admin())
            ->post(route('admin.verifikasi.terima', $laporan), $this->dataTerima())
            ->assertRedirect(route('admin.verifikasi.show', $laporan))
            ->assertSessionHas('gagal');

        $this->assertSame($asli, $laporan->fresh()->getAttributes());
    }

    // ---- Tolak ----

    public function test_tolak_dengan_alasan_valid(): void
    {
        $laporan = Laporan::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => 'Laporan duplikat dengan URB-2026-0003.'])
            ->assertRedirect(route('admin.verifikasi.index'))
            ->assertSessionHas('sukses', "Laporan {$laporan->nomor_tiket} ditolak.");

        $laporan->refresh();
        $this->assertSame(StatusLaporan::DITOLAK, (int) $laporan->id_status);
        $this->assertSame('Laporan duplikat dengan URB-2026-0003.', $laporan->alasan_penolakan);
    }

    public function test_tolak_tanpa_alasan_atau_terlalu_pendek_ditolak_validasi(): void
    {
        $laporan = Laporan::factory()->create();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => ''])
            ->assertSessionHasErrors(['alasan_penolakan' => 'Alasan penolakan wajib diisi.']);

        $this->actingAs($admin)
            ->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => 'pendek'])
            ->assertSessionHasErrors(['alasan_penolakan' => 'Alasan penolakan minimal 10 karakter.']);

        $laporan->refresh();
        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->id_status);
        $this->assertNull($laporan->alasan_penolakan);
    }

    public function test_tolak_laporan_yang_sudah_diverifikasi_atau_ditolak_menghasilkan_flash_gagal(): void
    {
        foreach (['diverifikasi', 'ditolak'] as $state) {
            $laporan = Laporan::factory()->{$state}()->create();
            $asli = $laporan->fresh()->getAttributes();

            $this->actingAs($this->admin())
                ->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => 'Alasan penolakan yang valid.'])
                ->assertRedirect(route('admin.verifikasi.show', $laporan))
                ->assertSessionHas('gagal');

            $this->assertSame($asli, $laporan->fresh()->getAttributes(), $state);
        }
    }

    public function test_laporan_ditolak_hilang_dari_daftar_verifikasi(): void
    {
        $laporan = Laporan::factory()->create(['judul' => 'Akan Ditolak']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.verifikasi.index'))->assertSee('Akan Ditolak');

        $this->actingAs($admin)
            ->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => 'Foto tidak menunjukkan kerusakan.']);

        $this->actingAs($admin)->get(route('admin.verifikasi.index'))->assertDontSee('Akan Ditolak');
    }

    public function test_form_tolak_tampil_hanya_untuk_laporan_menunggu_verifikasi(): void
    {
        $menunggu = Laporan::factory()->create();
        $selesai = Laporan::factory()->diverifikasi()->create();
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.verifikasi.show', $menunggu))
            ->assertOk()->assertSee('Tolak Laporan')->assertSee('Yakin menolak laporan ini?');
        $this->actingAs($admin)->get(route('admin.verifikasi.show', $selesai))
            ->assertOk()->assertDontSee('Tolak Laporan');
    }

    public function test_warga_pemilik_melihat_alasan_penolakan_warga_lain_tidak(): void
    {
        $pemilik = User::factory()->warga()->create();
        $lain = User::factory()->warga()->create();
        Laporan::factory()->ditolak()->create([
            'id_pelapor' => $pemilik->id_user,
            'alasan_penolakan' => 'Duplikat dengan laporan sebelumnya',
        ]);

        $this->actingAs($pemilik)->get(route('warga.laporan.index'))
            ->assertOk()->assertSee('Alasan ditolak: Duplikat dengan laporan sebelumnya');

        $this->actingAs($lain)->get(route('warga.laporan.index'))
            ->assertOk()->assertDontSee('Duplikat dengan laporan sebelumnya');
    }

    // ---- Akses ----

    public function test_warga_dan_petugas_mendapat_403(): void
    {
        $laporan = Laporan::factory()->create();

        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $user) {
            $this->actingAs($user)->get(route('admin.verifikasi.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.verifikasi.show', $laporan))->assertForbidden();
            $this->actingAs($user)->post(route('admin.verifikasi.terima', $laporan), $this->dataTerima())->assertForbidden();
            $this->actingAs($user)->post(route('admin.verifikasi.tolak', $laporan), ['alasan_penolakan' => 'Alasan penolakan valid.'])->assertForbidden();
        }

        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->fresh()->id_status);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $laporan = Laporan::factory()->create();

        $this->get(route('admin.verifikasi.index'))->assertRedirect(route('login'));
        $this->get(route('admin.verifikasi.show', $laporan))->assertRedirect(route('login'));
        $this->post(route('admin.verifikasi.terima', $laporan), [])->assertRedirect(route('login'));
    }

    public function test_menu_verifikasi_laporan_aktif_di_sidebar_admin(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('admin.verifikasi.index').'"', false);
    }
}
