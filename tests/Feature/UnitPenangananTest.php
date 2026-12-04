<?php

namespace Tests\Feature;

use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use Database\Seeders\UnitPenangananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitPenangananTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_dapat_melihat_daftar_pencarian_filter_dan_paginasi_unit(): void
    {
        $this->seed(UnitPenangananSeeder::class);
        $admin = $this->admin();

        // Paginasi: 12 data terbagi menjadi 10 di halaman 1 dan 2 di halaman 2.
        $halamanSatu = $this->actingAs($admin)->get(route('admin.unit.index'));
        $halamanSatu->assertOk();
        $this->assertCount(10, $halamanSatu->viewData('daftarUnit'));

        $halamanDua = $this->actingAs($admin)->get(route('admin.unit.index', ['page' => 2]));
        $halamanDua->assertOk();
        $this->assertCount(2, $halamanDua->viewData('daftarUnit'));

        // Pencarian berdasarkan nama unit maupun nomor kontak.
        $this->actingAs($admin)
            ->get(route('admin.unit.index', ['cari' => 'Perhubungan']))
            ->assertOk()
            ->assertSee('Dinas Perhubungan')
            ->assertDontSee('UPT Fasilitas Umum');

        $this->actingAs($admin)
            ->get(route('admin.unit.index', ['cari' => '022-4231921']))
            ->assertOk()
            ->assertSee('UPT Fasilitas Umum')
            ->assertDontSee('Dinas Perhubungan');

        // Filter berdasarkan kategori masalah.
        $kategoriDrainase = KategoriMasalah::where('nama_kategori', 'Drainase Bermasalah')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.unit.index', ['kategori' => $kategoriDrainase->id_kategori]))
            ->assertOk()
            ->assertSee('Dinas PUPR — Bidang Drainase')
            ->assertSee('Satgas Pengendalian Banjir dan Drainase')
            ->assertDontSee('Dinas Perhubungan');

        // Kombinasi pencarian kontak + filter kategori tetap akurat.
        $this->actingAs($admin)
            ->get(route('admin.unit.index', [
                'cari' => '022-7207315',
                'kategori' => $kategoriDrainase->id_kategori,
            ]))
            ->assertOk()
            ->assertSee('Satgas Pengendalian Banjir dan Drainase')
            ->assertDontSee('Dinas PUPR — Bidang Drainase')
            ->assertDontSee('Dinas Perhubungan');
    }

    public function test_admin_dapat_menambah_unit_penanganan(): void
    {
        $admin = $this->admin();
        $kategori = KategoriMasalah::factory()->create(['nama_kategori' => 'Penerangan Jalan']);

        $this->actingAs($admin)
            ->get(route('admin.unit.create'))
            ->assertOk()
            ->assertSee('Tambah Unit Penanganan');

        $this->actingAs($admin)
            ->post(route('admin.unit.store'), [
                'nama_unit' => 'UPTD Reaksi Cepat Kota',
                'id_kategori' => $kategori->id_kategori,
                'kontak' => '022-7209999',
                'keterangan' => 'Menangani perbaikan darurat lampu jalan utama.',
            ])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('unit_penanganan', [
            'nama_unit' => 'UPTD Reaksi Cepat Kota',
            'id_kategori' => $kategori->id_kategori,
            'kontak' => '022-7209999',
        ]);
    }

    public function test_admin_dapat_mengubah_unit_penanganan(): void
    {
        $admin = $this->admin();
        $kategoriLama = KategoriMasalah::factory()->create();
        $kategoriBaru = KategoriMasalah::factory()->create();
        UnitPenanganan::factory()->create(['nama_unit' => 'Unit Pembanding']);
        $unit = UnitPenanganan::factory()->create([
            'nama_unit' => 'Unit Awal',
            'id_kategori' => $kategoriLama->id_kategori,
            'kontak' => '022-1111111',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.unit.edit', $unit))
            ->assertOk()
            ->assertSee('Unit Awal');

        // Memperbarui tanpa mengganti nama unit sendiri tidak dianggap duplikat.
        $this->actingAs($admin)
            ->put(route('admin.unit.update', $unit), [
                'nama_unit' => 'Unit Awal',
                'id_kategori' => $kategoriBaru->id_kategori,
                'kontak' => '022-2222222',
                'keterangan' => 'Keterangan diperbarui',
            ])
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('unit_penanganan', [
            'id_unit' => $unit->id_unit,
            'nama_unit' => 'Unit Awal',
            'id_kategori' => $kategoriBaru->id_kategori,
            'kontak' => '022-2222222',
            'keterangan' => 'Keterangan diperbarui',
        ]);
    }

    public function test_admin_dapat_menghapus_unit_yang_tidak_dipakai_laporan(): void
    {
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Unit Siap Hapus']);

        $this->actingAs($this->admin())
            ->delete(route('admin.unit.destroy', $unit))
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('unit_penanganan', ['id_unit' => $unit->id_unit]);
    }

    public function test_unit_yang_masih_terkait_laporan_ditolak_saat_dihapus(): void
    {
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Unit Aktif']);
        Laporan::factory()->diverifikasi()->create(['id_unit' => $unit->id_unit]);

        $this->actingAs($this->admin())
            ->delete(route('admin.unit.destroy', $unit))
            ->assertRedirect(route('admin.unit.index'))
            ->assertSessionHas('gagal');

        $this->assertDatabaseHas('unit_penanganan', ['id_unit' => $unit->id_unit]);
    }

    public function test_validasi_error_saat_input_kosong_duplikat_atau_tidak_valid(): void
    {
        $admin = $this->admin();
        $unitAda = UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Eksisting']);
        $unitLain = UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Kedua']);

        // Input wajib kosong saat store.
        $this->actingAs($admin)
            ->post(route('admin.unit.store'), [
                'nama_unit' => '',
                'id_kategori' => '',
                'kontak' => '',
                'keterangan' => '',
            ])
            ->assertSessionHasErrors(['nama_unit' => 'Nama unit wajib diisi.']);

        // Nama duplikat & kategori tidak valid saat store.
        $this->actingAs($admin)
            ->post(route('admin.unit.store'), [
                'nama_unit' => 'Dinas Eksisting',
                'id_kategori' => 99999,
            ])
            ->assertSessionHasErrors([
                'nama_unit' => 'Nama unit sudah digunakan.',
                'id_kategori' => 'Kategori tidak valid.',
            ]);

        // Nama duplikat milik unit lain saat update.
        $this->actingAs($admin)
            ->put(route('admin.unit.update', $unitLain), [
                'nama_unit' => $unitAda->nama_unit,
            ])
            ->assertSessionHasErrors(['nama_unit' => 'Nama unit sudah digunakan.']);

        // Melebihi batas karakter.
        $this->actingAs($admin)
            ->post(route('admin.unit.store'), [
                'nama_unit' => str_repeat('x', 101),
                'kontak' => str_repeat('1', 51),
                'keterangan' => str_repeat('y', 501),
            ])
            ->assertSessionHasErrors([
                'nama_unit' => 'Nama unit maksimal 100 karakter.',
                'kontak' => 'Kontak maksimal 50 karakter.',
                'keterangan' => 'Keterangan maksimal 500 karakter.',
            ]);
    }

    public function test_pembatasan_akses_tamu_warga_dan_petugas(): void
    {
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Unit Terlindungi']);

        // Tamu diarahkan ke halaman login.
        $this->get(route('admin.unit.index'))->assertRedirect(route('login'));
        $this->post(route('admin.unit.store'), ['nama_unit' => 'Coba'])->assertRedirect(route('login'));
        $this->delete(route('admin.unit.destroy', $unit))->assertRedirect(route('login'));

        // Warga dan petugas mendapat 403 Forbidden untuk seluruh aksi CRUD.
        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.unit.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.unit.create'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.unit.store'), ['nama_unit' => 'Ilegal'])->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.unit.edit', $unit))->assertForbidden();
            $this->actingAs($nonAdmin)->put(route('admin.unit.update', $unit), ['nama_unit' => 'Ubah'])->assertForbidden();
            $this->actingAs($nonAdmin)->delete(route('admin.unit.destroy', $unit))->assertForbidden();
        }

        $this->assertDatabaseHas('unit_penanganan', [
            'id_unit' => $unit->id_unit,
            'nama_unit' => 'Unit Terlindungi',
        ]);
    }
}
