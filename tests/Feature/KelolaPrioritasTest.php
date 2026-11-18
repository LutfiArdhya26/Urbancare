<?php

namespace Tests\Feature;

use App\Models\Prioritas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaPrioritasTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_bisa_melihat_daftar_dan_mencari(): void
    {
        Prioritas::factory()->create(['nama_prioritas' => 'Mendesak']);
        Prioritas::factory()->create(['nama_prioritas' => 'Santai']);

        $this->actingAs($this->admin())->get(route('admin.prioritas.index'))
            ->assertOk()->assertSee('Mendesak')->assertSee('Santai');

        $this->actingAs($this->admin())->get(route('admin.prioritas.index', ['cari' => 'Santai']))
            ->assertOk()->assertSee('Santai')->assertDontSee('Mendesak');
    }

    public function test_kriteria_dipotong_80_karakter_di_daftar(): void
    {
        Prioritas::factory()->create(['nama_prioritas' => 'Panjang', 'kriteria' => str_repeat('a', 200)]);

        $this->actingAs($this->admin())->get(route('admin.prioritas.index'))
            ->assertOk()
            ->assertDontSee(str_repeat('a', 100))
            ->assertSee(str_repeat('a', 80));
    }

    public function test_admin_bisa_membuka_form_tambah_dan_ubah(): void
    {
        $prioritas = Prioritas::factory()->create();

        $this->actingAs($this->admin())->get(route('admin.prioritas.create'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.prioritas.edit', $prioritas))
            ->assertOk()->assertSee($prioritas->nama_prioritas);
    }

    public function test_admin_bisa_menambah_prioritas(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.prioritas.store'), ['nama_prioritas' => 'Darurat', 'kriteria' => 'Bahaya langsung'])
            ->assertRedirect(route('admin.prioritas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('prioritas', ['nama_prioritas' => 'Darurat']);
    }

    public function test_admin_bisa_mengubah_prioritas_dengan_nama_sendiri(): void
    {
        $prioritas = Prioritas::factory()->create(['nama_prioritas' => 'Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.prioritas.update', $prioritas), ['nama_prioritas' => 'Lama', 'kriteria' => 'Baru'])
            ->assertRedirect(route('admin.prioritas.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin())
            ->put(route('admin.prioritas.update', $prioritas), ['nama_prioritas' => 'Baru', 'kriteria' => null])
            ->assertRedirect(route('admin.prioritas.index'));

        $this->assertDatabaseHas('prioritas', ['id_prioritas' => $prioritas->id_prioritas, 'nama_prioritas' => 'Baru']);
    }

    public function test_admin_bisa_menghapus_prioritas(): void
    {
        $prioritas = Prioritas::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.prioritas.destroy', $prioritas))
            ->assertRedirect(route('admin.prioritas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('prioritas', ['id_prioritas' => $prioritas->id_prioritas]);
    }

    public function test_nama_kosong_ditolak_dengan_pesan_indonesia(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.prioritas.store'), ['nama_prioritas' => ''])
            ->assertSessionHasErrors(['nama_prioritas' => 'Nama prioritas wajib diisi.']);
    }

    public function test_nama_duplikat_ditolak_dengan_pesan_indonesia(): void
    {
        Prioritas::factory()->create(['nama_prioritas' => 'Tinggi']);

        $this->actingAs($this->admin())
            ->post(route('admin.prioritas.store'), ['nama_prioritas' => 'Tinggi'])
            ->assertSessionHasErrors(['nama_prioritas' => 'Nama prioritas sudah digunakan.']);
    }

    public function test_nama_terlalu_panjang_dan_kriteria_terlalu_panjang_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.prioritas.store'), [
                'nama_prioritas' => str_repeat('a', 31),
                'kriteria' => str_repeat('a', 501),
            ])
            ->assertSessionHasErrors([
                'nama_prioritas' => 'Nama prioritas maksimal 30 karakter.',
                'kriteria' => 'Kriteria maksimal 500 karakter.',
            ]);
    }

    // TODO: tes "prioritas yang dipakai laporan tidak bisa dihapus" ditambahkan setelah PBI-04.

    public function test_warga_dan_petugas_mendapat_403(): void
    {
        foreach ([User::factory()->warga()->create(), User::factory()->petugas()->create()] as $pengguna) {
            $this->actingAs($pengguna)->get('/admin/prioritas')->assertForbidden();
        }
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/prioritas')->assertRedirect(route('login'));
    }
}
