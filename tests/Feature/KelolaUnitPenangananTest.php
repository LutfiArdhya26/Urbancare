<?php

namespace Tests\Feature;

use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaUnitPenangananTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_bisa_melihat_daftar_dan_mencari(): void
    {
        UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Alpha', 'kontak' => '022-1110001']);
        UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Beta', 'kontak' => '022-2220002']);

        $this->actingAs($this->admin())->get(route('admin.unit.index'))
            ->assertOk()->assertSee('Dinas Alpha')->assertSee('Dinas Beta');

        $this->actingAs($this->admin())->get(route('admin.unit.index', ['cari' => 'Beta']))
            ->assertOk()->assertSee('Dinas Beta')->assertDontSee('Dinas Alpha');

        $this->actingAs($this->admin())->get(route('admin.unit.index', ['cari' => '022-2220002']))
            ->assertOk()->assertSee('Dinas Beta')->assertDontSee('Dinas Alpha');
    }

    public function test_daftar_menampilkan_kategori_dan_memotong_keterangan(): void
    {
        $kategori = KategoriMasalah::factory()->create(['nama_kategori' => 'Kategori Uji']);
        UnitPenanganan::factory()->create([
            'nama_unit' => 'Unit Panjang',
            'id_kategori' => $kategori->id_kategori,
            'keterangan' => str_repeat('a', 200),
        ]);

        $this->actingAs($this->admin())->get(route('admin.unit.index'))
            ->assertOk()
            ->assertSee('Kategori Uji')
            ->assertDontSee(str_repeat('a', 100))
            ->assertSee(str_repeat('a', 80));
    }

    public function test_filter_kategori_bekerja(): void
    {
        $kategoriA = KategoriMasalah::factory()->create();
        $kategoriB = KategoriMasalah::factory()->create();
        UnitPenanganan::factory()->create(['nama_unit' => 'Unit Di A', 'id_kategori' => $kategoriA->id_kategori]);
        UnitPenanganan::factory()->create(['nama_unit' => 'Unit Di B', 'id_kategori' => $kategoriB->id_kategori]);

        $this->actingAs($this->admin())
            ->get(route('admin.unit.index', ['kategori' => $kategoriA->id_kategori]))
            ->assertOk()->assertSee('Unit Di A')->assertDontSee('Unit Di B');
    }

    public function test_label_pilihan_kosong_berbeda_di_filter_dan_form(): void
    {
        $this->actingAs($this->admin())->get(route('admin.unit.index'))
            ->assertOk()->assertSee('— Semua kategori —', false);

        $this->actingAs($this->admin())->get(route('admin.unit.create'))
            ->assertOk()
            ->assertSee('— Tidak terikat kategori —', false)
            ->assertDontSee('— Semua kategori —', false);
    }

    public function test_admin_bisa_membuka_form_ubah_dengan_kategori_terpilih(): void
    {
        $kategori = KategoriMasalah::factory()->create();
        $unit = UnitPenanganan::factory()->create(['id_kategori' => $kategori->id_kategori]);

        $this->actingAs($this->admin())->get(route('admin.unit.edit', $unit))
            ->assertOk()
            ->assertSee($unit->nama_unit)
            ->assertSee('value="'.$kategori->id_kategori.'" selected', false);
    }

    public function test_admin_bisa_menambah_unit(): void
    {
        $kategori = KategoriMasalah::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), [
                'nama_unit' => 'Dinas Baru',
                'id_kategori' => $kategori->id_kategori,
                'kontak' => '022-123456',
                'keterangan' => 'Keterangan unit',
            ])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('unit_penanganan', [
            'nama_unit' => 'Dinas Baru',
            'id_kategori' => $kategori->id_kategori,
            'kontak' => '022-123456',
        ]);
    }

    public function test_admin_bisa_menambah_unit_tanpa_kategori_dan_kontak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), [
                'nama_unit' => 'Unit Tanpa Kategori',
                'id_kategori' => '',
                'kontak' => '',
            ])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('unit_penanganan', [
            'nama_unit' => 'Unit Tanpa Kategori',
            'id_kategori' => null,
            'kontak' => null,
        ]);
    }

    public function test_admin_bisa_mengubah_unit_dengan_nama_sendiri(): void
    {
        $unitLain = UnitPenanganan::factory()->create(['nama_unit' => 'Unit Lain']);
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Nama Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.unit.update', $unit), ['nama_unit' => 'Nama Lama', 'keterangan' => 'Baru'])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin())
            ->put(route('admin.unit.update', $unit), ['nama_unit' => $unitLain->nama_unit])
            ->assertSessionHasErrors(['nama_unit' => 'Nama unit sudah digunakan.']);

        $this->actingAs($this->admin())
            ->put(route('admin.unit.update', $unit), ['nama_unit' => 'Nama Baru', 'id_kategori' => null])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('unit_penanganan', [
            'id_unit' => $unit->id_unit,
            'nama_unit' => 'Nama Baru',
            'id_kategori' => null,
        ]);
    }

    public function test_admin_bisa_menghapus_unit(): void
    {
        $unit = UnitPenanganan::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.unit.destroy', $unit))
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('unit_penanganan', ['id_unit' => $unit->id_unit]);
    }

    public function test_nama_kosong_ditolak_dengan_pesan_indonesia(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), ['nama_unit' => ''])
            ->assertSessionHasErrors(['nama_unit' => 'Nama unit wajib diisi.']);
    }

    public function test_nama_duplikat_ditolak_dengan_pesan_indonesia(): void
    {
        UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Kembar']);

        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), ['nama_unit' => 'Dinas Kembar'])
            ->assertSessionHasErrors(['nama_unit' => 'Nama unit sudah digunakan.']);
    }

    public function test_kategori_tidak_ada_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), ['nama_unit' => 'Unit X', 'id_kategori' => 99999])
            ->assertSessionHasErrors(['id_kategori' => 'Kategori tidak valid.']);

        $this->assertDatabaseCount('unit_penanganan', 0);
    }

    public function test_field_terlalu_panjang_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.unit.store'), [
                'nama_unit' => str_repeat('a', 101),
                'kontak' => str_repeat('1', 51),
                'keterangan' => str_repeat('a', 501),
            ])
            ->assertSessionHasErrors([
                'nama_unit' => 'Nama unit maksimal 100 karakter.',
                'kontak' => 'Kontak maksimal 50 karakter.',
                'keterangan' => 'Keterangan maksimal 500 karakter.',
            ]);
    }

    // TODO: tes "unit yang dipakai laporan tidak bisa dihapus" ditambahkan setelah PBI-04.

    public function test_warga_dan_petugas_mendapat_403(): void
    {
        $unit = UnitPenanganan::factory()->create();

        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $pengguna) {
            $this->actingAs($pengguna)->get('/admin/unit')->assertForbidden();
            $this->actingAs($pengguna)->delete(route('admin.unit.destroy', $unit))->assertForbidden();
        }

        $this->assertDatabaseHas('unit_penanganan', ['id_unit' => $unit->id_unit]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/unit')->assertRedirect(route('login'));
    }
}
