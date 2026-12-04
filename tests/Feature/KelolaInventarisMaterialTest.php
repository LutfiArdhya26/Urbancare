<?php

namespace Tests\Feature;

use App\Models\InventarisMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaInventarisMaterialTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nama_material' => 'Pasir Halus',
            'satuan' => 'ton',
            'stok' => 12,
            'keterangan' => 'Untuk campuran semen',
        ], $ubah);
    }

    public function test_admin_bisa_melihat_daftar_dan_mencari(): void
    {
        InventarisMaterial::factory()->create(['nama_material' => 'Besi Beton', 'satuan' => 'batang']);
        InventarisMaterial::factory()->create(['nama_material' => 'Cat Marka', 'satuan' => 'pail']);

        $this->actingAs($this->admin())->get(route('admin.inventaris.index'))
            ->assertOk()->assertSee('Besi Beton')->assertSee('Cat Marka');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['cari' => 'Marka']))
            ->assertOk()->assertSee('Cat Marka')->assertDontSee('Besi Beton');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['cari' => 'batang']))
            ->assertOk()->assertSee('Besi Beton')->assertDontSee('Cat Marka');
    }

    public function test_keterangan_dipotong_80_karakter_di_daftar(): void
    {
        InventarisMaterial::factory()->create(['keterangan' => str_repeat('a', 200)]);

        $this->actingAs($this->admin())->get(route('admin.inventaris.index'))
            ->assertOk()
            ->assertDontSee(str_repeat('a', 100))
            ->assertSee(str_repeat('a', 80));
    }

    public function test_label_menipis_tampil_untuk_stok_lima_atau_kurang(): void
    {
        InventarisMaterial::factory()->create(['nama_material' => 'Stok Nol', 'stok' => 0]);
        InventarisMaterial::factory()->create(['nama_material' => 'Stok Lima', 'stok' => 5]);

        $this->actingAs($this->admin())->get(route('admin.inventaris.index'))
            ->assertOk()
            ->assertSee('bg-red-100', false)
            ->assertSeeText('Menipis');
    }

    public function test_label_menipis_tidak_tampil_untuk_stok_enam_atau_lebih(): void
    {
        InventarisMaterial::factory()->create(['nama_material' => 'Stok Aman', 'stok' => 6]);

        $this->actingAs($this->admin())->get(route('admin.inventaris.index'))
            ->assertOk()
            ->assertSee('Stok Aman')
            ->assertDontSee('bg-red-100', false);
    }

    public function test_filter_stok_menipis_bekerja(): void
    {
        InventarisMaterial::factory()->create(['nama_material' => 'Stok Habis', 'stok' => 0]);
        InventarisMaterial::factory()->create(['nama_material' => 'Hampir Habis', 'stok' => 5]);
        InventarisMaterial::factory()->create(['nama_material' => 'Masih Banyak', 'stok' => 6]);

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['menipis' => 1]))
            ->assertOk()->assertSee('Hampir Habis')->assertSee('Stok Habis')->assertDontSee('Masih Banyak');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['status' => 'tersedia']))
            ->assertOk()->assertViewHas('statusStok', 'tersedia')->assertSee('Masih Banyak')->assertDontSee('Hampir Habis')->assertDontSee('Stok Habis');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['status' => 'menipis']))
            ->assertOk()->assertViewHas('statusStok', 'menipis')->assertSee('Hampir Habis')->assertDontSee('Masih Banyak')->assertDontSee('Stok Habis');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index', ['status' => 'habis']))
            ->assertOk()->assertViewHas('statusStok', 'habis')->assertSee('Stok Habis')->assertDontSee('Hampir Habis')->assertDontSee('Masih Banyak');

        $this->actingAs($this->admin())->get(route('admin.inventaris.index'))
            ->assertOk()->assertSee('Hampir Habis')->assertSee('Masih Banyak')->assertSee('Stok Habis');
    }

    public function test_admin_bisa_membuka_form_tambah_dan_ubah(): void
    {
        $material = InventarisMaterial::factory()->create();

        $this->actingAs($this->admin())->get(route('admin.inventaris.create'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.inventaris.edit', $material))
            ->assertOk()->assertSee($material->nama_material);
    }

    public function test_admin_bisa_menambah_material(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid())
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('inventaris_material', [
            'nama_material' => 'Pasir Halus',
            'satuan' => 'ton',
            'stok' => 12,
        ]);
    }

    public function test_stok_nol_diterima(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['stok' => 0, 'keterangan' => null]))
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('inventaris_material', ['nama_material' => 'Pasir Halus', 'stok' => 0]);
    }

    public function test_admin_bisa_mengubah_material_dengan_nama_sendiri(): void
    {
        $materialLain = InventarisMaterial::factory()->create(['nama_material' => 'Material Lain', 'stok' => 8]);
        $material = InventarisMaterial::factory()->create(['nama_material' => 'Nama Lama', 'stok' => 10]);

        $this->actingAs($this->admin())
            ->put(route('admin.inventaris.update', $material), $this->dataValid(['nama_material' => 'Nama Lama', 'stok' => 3]))
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin())
            ->put(route('admin.inventaris.update', $material), $this->dataValid(['nama_material' => $materialLain->nama_material, 'stok' => 3]))
            ->assertSessionHasErrors(['nama_material' => 'Nama material sudah digunakan.']);

        $this->actingAs($this->admin())
            ->put(route('admin.inventaris.update', $material), $this->dataValid(['nama_material' => 'Nama Baru', 'stok' => 40]))
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('inventaris_material', [
            'id_material' => $material->id_material,
            'nama_material' => 'Nama Baru',
            'stok' => 40,
        ]);
    }

    public function test_admin_bisa_menghapus_material(): void
    {
        $material = InventarisMaterial::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.inventaris.destroy', $material))
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('inventaris_material', ['id_material' => $material->id_material]);
    }

    public function test_stok_negatif_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['stok' => -1]))
            ->assertSessionHasErrors(['stok' => 'Stok tidak boleh kurang dari 0.']);

        $this->assertDatabaseCount('inventaris_material', 0);
    }

    public function test_stok_bukan_bilangan_bulat_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['stok' => 2.5]))
            ->assertSessionHasErrors(['stok' => 'Stok harus berupa bilangan bulat.']);

        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['stok' => 'banyak']))
            ->assertSessionHasErrors(['stok' => 'Stok harus berupa bilangan bulat.']);
    }

    public function test_stok_melebihi_kapasitas_kolom_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['stok' => 4294967296]))
            ->assertSessionHasErrors(['stok' => 'Stok terlalu besar.']);

        $this->assertDatabaseCount('inventaris_material', 0);
    }

    public function test_nama_kosong_ditolak_dengan_pesan_indonesia(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), [])
            ->assertSessionHasErrors([
                'nama_material' => 'Nama material wajib diisi.',
                'satuan' => 'Satuan wajib diisi.',
                'stok' => 'Stok wajib diisi.',
            ]);
    }

    public function test_nama_duplikat_ditolak_dengan_pesan_indonesia(): void
    {
        InventarisMaterial::factory()->create(['nama_material' => 'Semen']);

        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid(['nama_material' => 'Semen']))
            ->assertSessionHasErrors(['nama_material' => 'Nama material sudah digunakan.']);
    }

    public function test_field_terlalu_panjang_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.inventaris.store'), $this->dataValid([
                'nama_material' => str_repeat('a', 101),
                'satuan' => str_repeat('a', 21),
                'keterangan' => str_repeat('a', 501),
            ]))
            ->assertSessionHasErrors([
                'nama_material' => 'Nama material maksimal 100 karakter.',
                'satuan' => 'Satuan maksimal 20 karakter.',
                'keterangan' => 'Keterangan maksimal 500 karakter.',
            ]);
    }

    public function test_warga_dan_petugas_mendapat_403(): void
    {
        $material = InventarisMaterial::factory()->create();

        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $pengguna) {
            $this->actingAs($pengguna)->get('/admin/inventaris')->assertForbidden();
            $this->actingAs($pengguna)->delete(route('admin.inventaris.destroy', $material))->assertForbidden();
        }

        $this->assertDatabaseHas('inventaris_material', ['id_material' => $material->id_material]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/inventaris')->assertRedirect(route('login'));
    }
}
