<?php

namespace Tests\Feature;

use App\Models\FasilitasKota;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaFasilitasKotaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function dataValid(Wilayah $kelurahan, array $ubah = []): array
    {
        return array_merge([
            'nama_fasilitas' => 'Jalan Percobaan',
            'jenis' => 'Jalan',
            'id_kecamatan' => $kelurahan->id_induk,
            'id_wilayah' => $kelurahan->id_wilayah,
            'alamat' => 'Jl. Percobaan No. 1',
        ], $ubah);
    }

    public function test_admin_bisa_melihat_daftar_dan_mencari(): void
    {
        FasilitasKota::factory()->create(['nama_fasilitas' => 'Alpha Satu']);
        FasilitasKota::factory()->create(['nama_fasilitas' => 'Beta Dua']);

        $this->actingAs($this->admin())->get(route('admin.fasilitas.index'))
            ->assertOk()->assertSee('Alpha Satu')->assertSee('Beta Dua');

        $this->actingAs($this->admin())->get(route('admin.fasilitas.index', ['cari' => 'Beta']))
            ->assertOk()->assertSee('Beta Dua')->assertDontSee('Alpha Satu');
    }

    public function test_daftar_menampilkan_kelurahan_dan_kecamatan(): void
    {
        $kecamatan = Wilayah::factory()->create(['nama_wilayah' => 'Kecamatan Uji']);
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create(['nama_wilayah' => 'Kelurahan Uji']);
        FasilitasKota::factory()->create(['id_wilayah' => $kelurahan->id_wilayah, 'nama_fasilitas' => 'Fasilitas Uji']);

        $this->actingAs($this->admin())->get(route('admin.fasilitas.index'))
            ->assertOk()->assertSee('Kelurahan Uji')->assertSee('Kecamatan Uji');
    }

    public function test_filter_kecamatan_bekerja(): void
    {
        $kecamatanA = Wilayah::factory()->create();
        $kecamatanB = Wilayah::factory()->create();
        $kelurahanA = Wilayah::factory()->kelurahan($kecamatanA)->create();
        $kelurahanB = Wilayah::factory()->kelurahan($kecamatanB)->create();
        FasilitasKota::factory()->create(['id_wilayah' => $kelurahanA->id_wilayah, 'nama_fasilitas' => 'Fasilitas Di A']);
        FasilitasKota::factory()->create(['id_wilayah' => $kelurahanB->id_wilayah, 'nama_fasilitas' => 'Fasilitas Di B']);

        $this->actingAs($this->admin())
            ->get(route('admin.fasilitas.index', ['kecamatan' => $kecamatanA->id_wilayah]))
            ->assertOk()->assertSee('Fasilitas Di A')->assertDontSee('Fasilitas Di B');
    }

    public function test_filter_jenis_bekerja(): void
    {
        FasilitasKota::factory()->create(['nama_fasilitas' => 'Sebuah Halte', 'jenis' => 'Halte']);
        FasilitasKota::factory()->create(['nama_fasilitas' => 'Sebuah Taman', 'jenis' => 'Taman']);

        $this->actingAs($this->admin())
            ->get(route('admin.fasilitas.index', ['jenis' => 'Halte']))
            ->assertOk()->assertSee('Sebuah Halte')->assertDontSee('Sebuah Taman');
    }

    public function test_filter_kecamatan_dan_jenis_digabung(): void
    {
        $kecamatan = Wilayah::factory()->create();
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create();
        FasilitasKota::factory()->create(['id_wilayah' => $kelurahan->id_wilayah, 'nama_fasilitas' => 'Cocok Dua Syarat', 'jenis' => 'Halte']);
        FasilitasKota::factory()->create(['id_wilayah' => $kelurahan->id_wilayah, 'nama_fasilitas' => 'Jenis Salah', 'jenis' => 'Taman']);
        FasilitasKota::factory()->create(['nama_fasilitas' => 'Kecamatan Salah', 'jenis' => 'Halte']);

        $this->actingAs($this->admin())
            ->get(route('admin.fasilitas.index', ['kecamatan' => $kecamatan->id_wilayah, 'jenis' => 'Halte']))
            ->assertOk()
            ->assertSee('Cocok Dua Syarat')
            ->assertDontSee('Jenis Salah')
            ->assertDontSee('Kecamatan Salah');
    }

    public function test_admin_bisa_membuka_form_tambah(): void
    {
        $this->actingAs($this->admin())->get(route('admin.fasilitas.create'))
            ->assertOk()->assertSee('Penerangan Jalan');
    }

    public function test_admin_bisa_menambah_fasilitas(): void
    {
        $kelurahan = Wilayah::factory()->kelurahan()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), $this->dataValid($kelurahan))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('fasilitas_kota', [
            'nama_fasilitas' => 'Jalan Percobaan',
            'id_wilayah' => $kelurahan->id_wilayah,
        ]);
    }

    public function test_form_edit_memilih_kecamatan_dan_kelurahan_tersimpan(): void
    {
        $kecamatan = Wilayah::factory()->create();
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create();
        $fasilitas = FasilitasKota::factory()->create(['id_wilayah' => $kelurahan->id_wilayah, 'jenis' => 'Drainase']);

        $this->actingAs($this->admin())->get(route('admin.fasilitas.edit', $fasilitas))
            ->assertOk()
            ->assertSee('value="'.$kecamatan->id_wilayah.'" selected', false)
            ->assertSee('data-terpilih="'.$kelurahan->id_wilayah.'"', false)
            ->assertSee('value="Drainase" selected', false);
    }

    public function test_pilihan_dipertahankan_saat_validasi_gagal(): void
    {
        $kecamatan = Wilayah::factory()->create();
        $kelurahan = Wilayah::factory()->kelurahan($kecamatan)->create();

        $this->actingAs($this->admin())
            ->from(route('admin.fasilitas.create'))
            ->post(route('admin.fasilitas.store'), $this->dataValid($kelurahan, ['nama_fasilitas' => '']))
            ->assertRedirect(route('admin.fasilitas.create'))
            ->assertSessionHasErrors('nama_fasilitas');

        $this->actingAs($this->admin())
            ->withSession([
                '_old_input' => [
                    'id_kecamatan' => (string) $kecamatan->id_wilayah,
                    'id_wilayah' => (string) $kelurahan->id_wilayah,
                ],
            ])
            ->get(route('admin.fasilitas.create'))
            ->assertOk()
            ->assertSee('value="'.$kecamatan->id_wilayah.'" selected', false)
            ->assertSee('data-terpilih="'.$kelurahan->id_wilayah.'"', false);
    }

    public function test_admin_bisa_mengubah_fasilitas(): void
    {
        $fasilitas = FasilitasKota::factory()->create(['nama_fasilitas' => 'Lama']);
        $kelurahanBaru = Wilayah::factory()->kelurahan()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.fasilitas.update', $fasilitas), $this->dataValid($kelurahanBaru, [
                'nama_fasilitas' => 'Baru',
                'jenis' => 'Taman',
            ]))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('fasilitas_kota', [
            'id_fasilitas' => $fasilitas->id_fasilitas,
            'nama_fasilitas' => 'Baru',
            'jenis' => 'Taman',
            'id_wilayah' => $kelurahanBaru->id_wilayah,
        ]);
    }

    public function test_admin_bisa_menghapus_fasilitas(): void
    {
        $fasilitas = FasilitasKota::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.fasilitas.destroy', $fasilitas))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('fasilitas_kota', ['id_fasilitas' => $fasilitas->id_fasilitas]);
    }

    public function test_id_wilayah_berupa_kecamatan_ditolak(): void
    {
        $kecamatan = Wilayah::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), [
                'nama_fasilitas' => 'Jalan Percobaan',
                'jenis' => 'Jalan',
                'id_wilayah' => $kecamatan->id_wilayah,
                'alamat' => 'Jl. Percobaan',
            ])
            ->assertSessionHasErrors(['id_wilayah' => 'Kelurahan tidak valid. Pilih wilayah tingkat kelurahan.']);

        $this->assertDatabaseCount('fasilitas_kota', 0);
    }

    public function test_id_wilayah_tidak_ada_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), [
                'nama_fasilitas' => 'Jalan Percobaan',
                'jenis' => 'Jalan',
                'id_wilayah' => 99999,
                'alamat' => 'Jl. Percobaan',
            ])
            ->assertSessionHasErrors('id_wilayah');
    }

    public function test_jenis_di_luar_daftar_ditolak(): void
    {
        $kelurahan = Wilayah::factory()->kelurahan()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), $this->dataValid($kelurahan, ['jenis' => 'Gedung Pencakar Langit']))
            ->assertSessionHasErrors(['jenis' => 'Jenis fasilitas tidak valid.']);

        $this->assertDatabaseCount('fasilitas_kota', 0);
    }

    public function test_field_wajib_kosong_ditolak_dengan_pesan_indonesia(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), [])
            ->assertSessionHasErrors([
                'nama_fasilitas' => 'Nama fasilitas wajib diisi.',
                'jenis' => 'Jenis fasilitas wajib dipilih.',
                'id_wilayah' => 'Kelurahan wajib dipilih.',
                'alamat' => 'Alamat wajib diisi.',
            ]);
    }

    public function test_nama_dan_alamat_terlalu_panjang_ditolak(): void
    {
        $kelurahan = Wilayah::factory()->kelurahan()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.fasilitas.store'), $this->dataValid($kelurahan, [
                'nama_fasilitas' => str_repeat('a', 101),
                'alamat' => str_repeat('a', 256),
            ]))
            ->assertSessionHasErrors([
                'nama_fasilitas' => 'Nama fasilitas maksimal 100 karakter.',
                'alamat' => 'Alamat maksimal 255 karakter.',
            ]);
    }

    // TODO: tes "fasilitas yang dipakai laporan/inspeksi/program tidak bisa dihapus"
    // ditambahkan setelah model terkait ada di main.

    public function test_warga_dan_petugas_mendapat_403(): void
    {
        $fasilitas = FasilitasKota::factory()->create();

        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $pengguna) {
            $this->actingAs($pengguna)->get('/admin/fasilitas')->assertForbidden();
            $this->actingAs($pengguna)->get('/admin/fasilitas/create')->assertForbidden();
            $this->actingAs($pengguna)->delete(route('admin.fasilitas.destroy', $fasilitas))->assertForbidden();
        }

        $this->assertDatabaseHas('fasilitas_kota', ['id_fasilitas' => $fasilitas->id_fasilitas]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/fasilitas')->assertRedirect(route('login'));
    }
}
