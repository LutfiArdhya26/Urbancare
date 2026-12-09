<?php

namespace Tests\Feature;

use App\Models\FasilitasKota;
use App\Models\KategoriMasalah;
use App\Models\Laporan;
use App\Models\ProgramPemeliharaan;
use App\Models\StatusLaporan;
use App\Models\UnitPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramPemeliharaanDanDashboardAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(StatusLaporanSeeder::class);
    }

    public function test_admin_melihat_daftar_program_pemeliharaan_beserta_pencarian_filter_status_dan_paginasi(): void
    {
        $admin = User::factory()->admin()->create();
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Bina Marga']);

        $programBerjalan = ProgramPemeliharaan::factory()->berjalan()->create([
            'id_unit' => $unit->id_unit,
            'id_admin' => $admin->id_user,
            'nama_program' => 'Perbaikan Jalan Protokol',
            'deskripsi' => 'Penambalan aspal dan pengecatan marka jalan utama.',
        ]);

        $programSelesai = ProgramPemeliharaan::factory()->selesai()->create([
            'id_unit' => $unit->id_unit,
            'id_admin' => $admin->id_user,
            'nama_program' => 'Normalisasi Saluran Taman',
            'deskripsi' => 'Pembersihan sedimentasi saluran air taman kota.',
        ]);

        // Daftar utama
        $this->actingAs($admin)
            ->get(route('admin.program.index'))
            ->assertOk()
            ->assertSee('Perbaikan Jalan Protokol')
            ->assertSee('Normalisasi Saluran Taman')
            ->assertSee('Dinas Bina Marga')
            ->assertSee(route('admin.program.show', $programBerjalan), false)
            ->assertSee(route('admin.program.edit', $programBerjalan), false);

        // Filter status
        $this->actingAs($admin)
            ->get(route('admin.program.index', ['status' => ProgramPemeliharaan::STATUS_BERJALAN]))
            ->assertOk()
            ->assertSee('Perbaikan Jalan Protokol')
            ->assertDontSee('Normalisasi Saluran Taman');

        // Pencarian kata kunci
        $this->actingAs($admin)
            ->get(route('admin.program.index', ['cari' => 'Saluran']))
            ->assertOk()
            ->assertSee('Normalisasi Saluran Taman')
            ->assertDontSee('Perbaikan Jalan Protokol');

        // Paginasi mempertahankan query string (> 10 data)
        ProgramPemeliharaan::factory()->berjalan()->count(11)->create([
            'id_unit' => $unit->id_unit,
            'id_admin' => $admin->id_user,
            'nama_program' => 'Perbaikan Rutin Jalan Sekunder',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.program.index', [
            'status' => ProgramPemeliharaan::STATUS_BERJALAN,
            'cari' => 'Perbaikan',
        ]));

        $response->assertOk();
        $this->assertStringContainsString('status=' . ProgramPemeliharaan::STATUS_BERJALAN, $response->getContent());
        $this->assertStringContainsString('cari=Perbaikan', $response->getContent());
        $this->assertStringContainsString('page=2', $response->getContent());
    }

    public function test_admin_dapat_menambah_melihat_detail_dan_validasi_gagal_program_pemeliharaan(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Nisrian Admin']);
        $unit = UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Penerangan Jalan']);
        $wilayah = Wilayah::factory()->kelurahan()->create(['nama_wilayah' => 'Kelurahan Dago']);
        $fasilitas = FasilitasKota::factory()->create([
            'id_wilayah' => $wilayah->id_wilayah,
            'nama_fasilitas' => 'Lampu Jalan Ir. H. Juanda',
        ]);

        // Halaman form tambah
        $this->actingAs($admin)
            ->get(route('admin.program.create'))
            ->assertOk()
            ->assertSee('Tambah Program Pemeliharaan Kota')
            ->assertSee('Dinas Penerangan Jalan');

        // Uji validasi gagal
        $this->actingAs($admin)
            ->post(route('admin.program.store'), [
                'nama_program' => '',
                'deskripsi' => 'Pendek',
                'id_unit' => '',
                'tanggal_mulai' => '2026-12-20',
                'tanggal_selesai' => '2026-12-10',
                'status' => 'StatusTidakAda',
            ])
            ->assertSessionHasErrors([
                'nama_program',
                'deskripsi',
                'id_unit',
                'tanggal_selesai',
                'status',
            ]);

        $this->assertDatabaseCount('program_pemeliharaan', 0);

        // Simpan program baru yang valid
        $this->actingAs($admin)
            ->post(route('admin.program.store'), [
                'nama_program' => 'Peremajaan PJU Koridor Dago',
                'deskripsi' => 'Penggantian lampu jalan konvensional ke LED hemat energi.',
                'id_wilayah' => $wilayah->id_wilayah,
                'id_fasilitas' => $fasilitas->id_fasilitas,
                'id_unit' => $unit->id_unit,
                'tanggal_mulai' => '2026-12-15',
                'tanggal_selesai' => '2026-12-30',
                'status' => ProgramPemeliharaan::STATUS_TERJADWAL,
            ])
            ->assertRedirect(route('admin.program.index'))
            ->assertSessionHas('sukses');

        $program = ProgramPemeliharaan::firstOrFail();
        $this->assertSame($admin->id_user, (int) $program->id_admin);
        $this->assertSame('Peremajaan PJU Koridor Dago', $program->nama_program);

        // Halaman detail
        $this->actingAs($admin)
            ->get(route('admin.program.show', $program))
            ->assertOk()
            ->assertSee('Peremajaan PJU Koridor Dago')
            ->assertSee('Penggantian lampu jalan konvensional ke LED hemat energi.')
            ->assertSee('Dinas Penerangan Jalan')
            ->assertSee('Kelurahan Dago')
            ->assertSee('Lampu Jalan Ir. H. Juanda')
            ->assertSee('Nisrian Admin')
            ->assertSee(ProgramPemeliharaan::STATUS_TERJADWAL);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_program_pemeliharaan(): void
    {
        $admin = User::factory()->admin()->create();
        $unitBaru = UnitPenanganan::factory()->create(['nama_unit' => 'Dinas Pertamanan']);
        $program = ProgramPemeliharaan::factory()->terjadwal()->create([
            'id_admin' => $admin->id_user,
            'nama_program' => 'Perawatan Taman Kota Lama',
        ]);

        // Halaman form ubah
        $this->actingAs($admin)
            ->get(route('admin.program.edit', $program))
            ->assertOk()
            ->assertSee('Ubah Program Pemeliharaan Kota')
            ->assertSee('Perawatan Taman Kota Lama');

        // Proses update
        $this->actingAs($admin)
            ->put(route('admin.program.update', $program), [
                'nama_program' => 'Revitalisasi Taman Kota Utama',
                'deskripsi' => 'Pemangkasan pohon, perbaikan bangku, dan pengecatan ulang area taman.',
                'id_wilayah' => $program->id_wilayah,
                'id_fasilitas' => $program->id_fasilitas,
                'id_unit' => $unitBaru->id_unit,
                'tanggal_mulai' => '2026-12-12',
                'tanggal_selesai' => '2026-12-28',
                'status' => ProgramPemeliharaan::STATUS_BERJALAN,
            ])
            ->assertRedirect(route('admin.program.index'))
            ->assertSessionHas('sukses');

        $program->refresh();
        $this->assertSame('Revitalisasi Taman Kota Utama', $program->nama_program);
        $this->assertSame(ProgramPemeliharaan::STATUS_BERJALAN, $program->status);
        $this->assertSame($unitBaru->id_unit, (int) $program->id_unit);

        // Proses hapus
        $this->actingAs($admin)
            ->delete(route('admin.program.destroy', $program))
            ->assertRedirect(route('admin.program.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('program_pemeliharaan', [
            'id_program' => $program->id_program,
        ]);
    }

    public function test_dashboard_admin_menampilkan_metrik_statistik_laporan_dan_program_pemeliharaan_yang_akurat(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $kategoriJalan = KategoriMasalah::factory()->create(['nama_kategori' => 'Jalan Rusak']);
        $kategoriLampu = KategoriMasalah::factory()->create(['nama_kategori' => 'Penerangan Jalan']);

        // Buat 6 laporan dengan distribusi status berbeda
        Laporan::factory()->menungguVerifikasi()->create([
            'id_kategori' => $kategoriJalan->id_kategori,
            'judul' => 'Aspal Mengelupas Jl. Asia Afrika',
        ]);
        Laporan::factory()->diverifikasi()->create([
            'id_kategori' => $kategoriJalan->id_kategori,
            'judul' => 'Lubang Besar Perempatan Braga',
        ]);
        Laporan::factory()->ditugaskan()->create([
            'id_kategori' => $kategoriLampu->id_kategori,
            'judul' => 'Lampu PJU Redup Jl. Riau',
        ]);
        Laporan::factory()->diproses()->create([
            'id_kategori' => $kategoriLampu->id_kategori,
            'judul' => 'Tiang PJU Miring Jl. Merdeka',
        ]);
        Laporan::factory()->selesai()->create([
            'id_kategori' => $kategoriJalan->id_kategori,
            'judul' => 'Trotoar Diperbaiki Jl. Ganesha',
        ]);
        Laporan::factory()->ditolak()->create([
            'id_kategori' => $kategoriLampu->id_kategori,
            'judul' => 'Laporan Tidak Lengkap',
        ]);

        // Buat 4 program pemeliharaan dengan status berbeda
        ProgramPemeliharaan::factory()->berjalan()->create([
            'id_admin' => $admin->id_user,
            'nama_program' => 'Pemeliharaan Drainase Pusat Kota',
        ]);
        ProgramPemeliharaan::factory()->terjadwal()->create([
            'id_admin' => $admin->id_user,
            'nama_program' => 'Pengecatan Zebra Cross Sekolah',
        ]);
        ProgramPemeliharaan::factory()->selesai()->create([
            'id_admin' => $admin->id_user,
            'nama_program' => 'Perawatan Taman Balai Kota',
        ]);
        ProgramPemeliharaan::factory()->ditunda()->create([
            'id_admin' => $admin->id_user,
            'nama_program' => 'Pengaspalan Jalan Lingkar',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Selamat datang, Admin Utama')
            ->assertSee('Jalan Rusak')
            ->assertSee('Penerangan Jalan')
            ->assertSee('Pemeliharaan Drainase Pusat Kota')
            ->assertViewHas('ringkasanLaporan', [
                'total' => 6,
                'menunggu_verifikasi' => 1,
                'diverifikasi' => 1,
                'ditugaskan' => 1,
                'diproses' => 1,
                'dalam_penanganan' => 2,
                'selesai' => 1,
                'ditolak' => 1,
            ])
            ->assertViewHas('ringkasanProgram', [
                'total' => 4,
                'terjadwal' => 1,
                'berjalan' => 1,
                'selesai' => 1,
                'ditunda' => 1,
            ]);

        $laporanTerbaru = $response->viewData('laporanTerbaru');
        $programTerbaru = $response->viewData('programTerbaru');
        $distribusiStatus = $response->viewData('distribusiStatus');

        $this->assertCount(5, $laporanTerbaru);
        $this->assertCount(4, $programTerbaru);
        $this->assertSame(ProgramPemeliharaan::STATUS_BERJALAN, $programTerbaru->first()->status);
        $this->assertSame(6, $distribusiStatus->sum('jumlah'));
    }

    public function test_guest_dan_role_non_admin_ditolak_mengakses_dashboard_admin_dan_crud_program_pemeliharaan(): void
    {
        $warga = User::factory()->warga()->create();
        $petugas = User::factory()->petugas()->create();
        $program = ProgramPemeliharaan::factory()->create();

        $ruteGet = [
            route('admin.dashboard'),
            route('admin.program.index'),
            route('admin.program.create'),
            route('admin.program.show', $program),
            route('admin.program.edit', $program),
        ];

        // Guest diarahkan ke /login
        foreach ($ruteGet as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post(route('admin.program.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.program.update', $program), [])->assertRedirect(route('login'));
        $this->delete(route('admin.program.destroy', $program))->assertRedirect(route('login'));

        // Warga & Petugas ditolak 403
        foreach ([$warga, $petugas] as $penggunaNonAdmin) {
            foreach ($ruteGet as $url) {
                $this->actingAs($penggunaNonAdmin)->get($url)->assertForbidden();
            }
            $this->actingAs($penggunaNonAdmin)->post(route('admin.program.store'), [])->assertForbidden();
            $this->actingAs($penggunaNonAdmin)->put(route('admin.program.update', $program), [])->assertForbidden();
            $this->actingAs($penggunaNonAdmin)->delete(route('admin.program.destroy', $program))->assertForbidden();
        }
    }
}
