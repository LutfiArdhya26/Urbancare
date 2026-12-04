<?php

namespace Tests\Feature;

use App\Models\InventarisMaterial;
use App\Models\User;
use Database\Seeders\MaterialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_dapat_melihat_daftar_badge_status_filter_dan_paginasi_material(): void
    {
        $this->seed(MaterialSeeder::class);
        $admin = $this->admin();

        // Paginasi: 12 material terbagi menjadi 10 di halaman 1 dan 2 di halaman 2.
        $halamanSatu = $this->actingAs($admin)->get(route('admin.inventaris.index'));
        $halamanSatu->assertOk()
            ->assertViewHas('statusStok', '')
            ->assertViewHas('ringkasanStok', [
                'total' => 12,
                'tersedia' => 6,
                'menipis' => 4,
                'habis' => 2,
            ])
            ->assertSeeText('Tersedia')
            ->assertSeeText('Menipis')
            ->assertSeeText('Habis');
        $this->assertCount(10, $halamanSatu->viewData('daftarMaterial'));

        $halamanDua = $this->actingAs($admin)->get(route('admin.inventaris.index', ['page' => 2]));
        $halamanDua->assertOk();
        $this->assertCount(2, $halamanDua->viewData('daftarMaterial'));

        // Pencarian berdasarkan nama material atau satuan.
        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['cari' => 'Hotmix']))
            ->assertOk()
            ->assertSee('Aspal Hotmix')
            ->assertDontSee('Semen');

        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['cari' => 'batang']))
            ->assertOk()
            ->assertSee('Besi Beton Ulir 12mm')
            ->assertDontSee('Aspal Hotmix')
            ->assertDontSee('Semen');

        // Filter status stok: Tersedia (> 5), Menipis (1-5), dan Habis (0).
        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['status' => 'tersedia']))
            ->assertOk()
            ->assertViewHas('statusStok', 'tersedia')
            ->assertSee('value="tersedia" selected', false)
            ->assertSee('Aspal Hotmix')
            ->assertDontSee('Lampu LED PJU 90W')
            ->assertDontSee('Cat Marka Jalan Thermoplastic');

        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['status' => 'menipis']))
            ->assertOk()
            ->assertViewHas('statusStok', 'menipis')
            ->assertSee('value="menipis" selected', false)
            ->assertSee('Lampu LED PJU 90W')
            ->assertDontSee('Aspal Hotmix')
            ->assertDontSee('Cat Marka Jalan Thermoplastic');

        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['status' => 'habis']))
            ->assertOk()
            ->assertViewHas('statusStok', 'habis')
            ->assertSee('value="habis" selected', false)
            ->assertSee('Cat Marka Jalan Thermoplastic')
            ->assertDontSee('Aspal Hotmix')
            ->assertDontSee('Lampu LED PJU 90W');

        // Kombinasi pencarian satuan + filter status stok tetap akurat.
        $this->actingAs($admin)
            ->get(route('admin.inventaris.index', ['cari' => 'buah', 'status' => 'menipis']))
            ->assertOk()
            ->assertSee('Bibit Tanaman Hias')
            ->assertSee('Kanstin Beton Trotoar')
            ->assertDontSee('Paving Block Segi Enam');
    }

    public function test_admin_dapat_menambah_material_baru(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.inventaris.create'))
            ->assertOk()
            ->assertSee('Tambah Material');

        $this->actingAs($admin)
            ->post(route('admin.inventaris.store'), [
                'nama_material' => 'Grill Besi Drainase',
                'satuan' => 'unit',
                'stok' => 15,
                'keterangan' => 'Penutup saluran tepi jalan raya.',
            ])
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('inventaris_material', [
            'nama_material' => 'Grill Besi Drainase',
            'satuan' => 'unit',
            'stok' => 15,
        ]);
    }

    public function test_admin_dapat_mengubah_material(): void
    {
        $admin = $this->admin();
        InventarisMaterial::factory()->create(['nama_material' => 'Material Pembanding']);
        $material = InventarisMaterial::factory()->create([
            'nama_material' => 'Cat Marka Lama',
            'satuan' => 'kg',
            'stok' => 10,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventaris.edit', $material))
            ->assertOk()
            ->assertSee('Cat Marka Lama');

        // Memperbarui stok dengan nama material yang sama tidak dianggap duplikat.
        $this->actingAs($admin)
            ->put(route('admin.inventaris.update', $material), [
                'nama_material' => 'Cat Marka Lama',
                'satuan' => 'pail',
                'stok' => 0,
                'keterangan' => 'Stok habis terpakai',
            ])
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('inventaris_material', [
            'id_material' => $material->id_material,
            'nama_material' => 'Cat Marka Lama',
            'satuan' => 'pail',
            'stok' => 0,
        ]);
    }

    public function test_admin_dapat_menghapus_material(): void
    {
        $material = InventarisMaterial::factory()->create(['nama_material' => 'Material Dihapus']);

        $this->actingAs($this->admin())
            ->delete(route('admin.inventaris.destroy', $material))
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('inventaris_material', ['id_material' => $material->id_material]);
    }

    public function test_validasi_error_saat_input_kosong_duplikat_atau_stok_tidak_valid(): void
    {
        $admin = $this->admin();
        $materialAda = InventarisMaterial::factory()->create(['nama_material' => 'Semen Eksisting']);
        $materialLain = InventarisMaterial::factory()->create(['nama_material' => 'Pasir Eksisting']);

        // Input wajib kosong saat store.
        $this->actingAs($admin)
            ->post(route('admin.inventaris.store'), [
                'nama_material' => '',
                'satuan' => '',
                'stok' => '',
            ])
            ->assertSessionHasErrors([
                'nama_material' => 'Nama material wajib diisi.',
                'satuan' => 'Satuan wajib diisi.',
                'stok' => 'Stok wajib diisi.',
            ]);

        // Nama duplikat & stok negatif.
        $this->actingAs($admin)
            ->post(route('admin.inventaris.store'), [
                'nama_material' => $materialAda->nama_material,
                'satuan' => 'sak',
                'stok' => -5,
            ])
            ->assertSessionHasErrors([
                'nama_material' => 'Nama material sudah digunakan.',
                'stok' => 'Stok tidak boleh kurang dari 0.',
            ]);

        // Stok bukan bilangan bulat.
        $this->actingAs($admin)
            ->post(route('admin.inventaris.store'), [
                'nama_material' => 'Material Uji',
                'satuan' => 'unit',
                'stok' => 'bukan-angka',
            ])
            ->assertSessionHasErrors(['stok' => 'Stok harus berupa bilangan bulat.']);

        // Nama duplikat milik material lain saat update.
        $this->actingAs($admin)
            ->put(route('admin.inventaris.update', $materialLain), [
                'nama_material' => $materialAda->nama_material,
                'satuan' => 'm3',
                'stok' => 5,
            ])
            ->assertSessionHasErrors(['nama_material' => 'Nama material sudah digunakan.']);

        // Melebihi batas karakter.
        $this->actingAs($admin)
            ->post(route('admin.inventaris.store'), [
                'nama_material' => str_repeat('a', 101),
                'satuan' => str_repeat('b', 21),
                'stok' => 10,
                'keterangan' => str_repeat('c', 501),
            ])
            ->assertSessionHasErrors([
                'nama_material' => 'Nama material maksimal 100 karakter.',
                'satuan' => 'Satuan maksimal 20 karakter.',
                'keterangan' => 'Keterangan maksimal 500 karakter.',
            ]);
    }

    public function test_pembatasan_akses_tamu_warga_dan_petugas(): void
    {
        $material = InventarisMaterial::factory()->create(['nama_material' => 'Material Terlindungi']);

        // Tamu diarahkan ke halaman login.
        $this->get(route('admin.inventaris.index'))->assertRedirect(route('login'));
        $this->post(route('admin.inventaris.store'), [])->assertRedirect(route('login'));
        $this->delete(route('admin.inventaris.destroy', $material))->assertRedirect(route('login'));

        // Warga dan petugas mendapat 403 Forbidden untuk seluruh aksi CRUD.
        $payload = ['nama_material' => 'Ilegal', 'satuan' => 'unit', 'stok' => 1];
        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.inventaris.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.inventaris.create'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.inventaris.store'), $payload)->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.inventaris.edit', $material))->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('admin.inventaris.update', $material), $payload)->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.inventaris.destroy', $material))->assertForbidden();
        }

        $this->assertDatabaseHas('inventaris_material', [
            'id_material' => $material->id_material,
            'nama_material' => 'Material Terlindungi',
        ]);
    }
}
