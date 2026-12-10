<?php

namespace Tests\Feature;

use App\Models\AspirasiSaran;
use App\Models\Laporan;
use App\Models\UlasanPenanganan;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UlasanDanAspirasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(StatusLaporanSeeder::class);
    }

    // ---- Ulasan Penanganan (Warga) ----

    public function test_warga_dapat_memberi_ulasan_pada_laporan_selesai_miliknya_dan_melihat_riwayatnya(): void
    {
        $warga = User::factory()->warga()->create();
        $laporanSelesai = Laporan::factory()->selesai()->create([
            'id_pelapor' => $warga->id_user,
            'judul' => 'Perbaikan Trotoar Depan Stasiun',
        ]);

        // Laporan selesai siap diulas tampil di index
        $this->actingAs($warga)
            ->get(route('warga.ulasan.index'))
            ->assertOk()
            ->assertSee('Perbaikan Trotoar Depan Stasiun')
            ->assertSee(route('warga.ulasan.create', $laporanSelesai), false);

        // Buka form beri ulasan
        $this->actingAs($warga)
            ->get(route('warga.ulasan.create', $laporanSelesai))
            ->assertOk()
            ->assertSee('Beri Ulasan Penanganan')
            ->assertSee($laporanSelesai->nomor_tiket);

        // Validasi gagal (rating di luar 1-5 & komentar terlalu pendek)
        $this->actingAs($warga)
            ->post(route('warga.ulasan.store', $laporanSelesai), [
                'rating' => 7,
                'komentar' => 'Ok',
            ])
            ->assertSessionHasErrors(['rating', 'komentar']);

        $this->assertDatabaseCount('ulasan_penanganan', 0);

        // Simpan ulasan valid
        $this->actingAs($warga)
            ->post(route('warga.ulasan.store', $laporanSelesai), [
                'rating' => 5,
                'komentar' => 'Penanganan sangat cepat, rapi, dan memuaskan.',
            ])
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('ulasan_penanganan', [
            'id_laporan' => $laporanSelesai->id_laporan,
            'id_warga' => $warga->id_user,
            'rating' => 5,
            'komentar' => 'Penanganan sangat cepat, rapi, dan memuaskan.',
        ]);

        // Tampil di riwayat ulasan & tidak bisa diulas kedua kalinya
        $this->actingAs($warga)
            ->get(route('warga.ulasan.index'))
            ->assertOk()
            ->assertSee('Penanganan sangat cepat, rapi, dan memuaskan.')
            ->assertSee('(5/5');

        $this->actingAs($warga)
            ->post(route('warga.ulasan.store', $laporanSelesai), [
                'rating' => 4,
                'komentar' => 'Mencoba mengirim ulasan ganda.',
            ])
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('gagal');

        $this->assertDatabaseCount('ulasan_penanganan', 1);

        // Paginasi laporan selesai yang belum diulas (> 6 item) memakai parameter halaman_laporan
        Laporan::factory()->selesai()->count(7)->create([
            'id_pelapor' => $warga->id_user,
        ]);

        $responsePaginasi = $this->actingAs($warga)->get(route('warga.ulasan.index'));
        $responsePaginasi->assertOk();
        $this->assertStringContainsString('halaman_laporan=2', $responsePaginasi->getContent());
    }

    public function test_warga_ditolak_mengulas_laporan_belum_selesai_atau_milik_warga_lain(): void
    {
        $wargaA = User::factory()->warga()->create();
        $wargaB = User::factory()->warga()->create();

        $laporanDiproses = Laporan::factory()->diproses()->create([
            'id_pelapor' => $wargaA->id_user,
        ]);

        $laporanMilikB = Laporan::factory()->selesai()->create([
            'id_pelapor' => $wargaB->id_user,
        ]);

        // Laporan belum selesai ditolak
        $this->actingAs($wargaA)
            ->get(route('warga.ulasan.create', $laporanDiproses))
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('gagal');

        $this->actingAs($wargaA)
            ->post(route('warga.ulasan.store', $laporanDiproses), [
                'rating' => 4,
                'komentar' => 'Penanganan masih berlangsung.',
            ])
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('gagal');

        // Laporan milik warga lain ditolak 403
        $this->actingAs($wargaA)
            ->get(route('warga.ulasan.create', $laporanMilikB))
            ->assertForbidden();

        $this->actingAs($wargaA)
            ->post(route('warga.ulasan.store', $laporanMilikB), [
                'rating' => 5,
                'komentar' => 'Mencoba mengulas laporan orang lain.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('ulasan_penanganan', 0);
    }

    // ---- Ulasan Penanganan (Admin) ----

    public function test_warga_dapat_mengubah_ulasan_miliknya(): void
    {
        $warga = User::factory()->warga()->create();
        $laporan = Laporan::factory()->selesai()->create(['id_pelapor' => $warga->id_user]);
        $ulasan = UlasanPenanganan::factory()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_warga' => $warga->id_user,
            'rating' => 2,
            'komentar' => 'Penanganan masih kurang rapi.',
        ]);

        // Tombol ubah & hapus tampil di riwayat
        $this->actingAs($warga)
            ->get(route('warga.ulasan.index'))
            ->assertOk()
            ->assertSee(route('warga.ulasan.edit', $ulasan), false)
            ->assertSee(route('warga.ulasan.destroy', $ulasan), false);

        // Form ubah terisi data lama
        $this->actingAs($warga)
            ->get(route('warga.ulasan.edit', $ulasan))
            ->assertOk()
            ->assertSee('Ubah Ulasan Penanganan')
            ->assertSee($laporan->nomor_tiket)
            ->assertSee('Penanganan masih kurang rapi.');

        // Validasi gagal tidak mengubah data
        $this->actingAs($warga)
            ->from(route('warga.ulasan.edit', $ulasan))
            ->put(route('warga.ulasan.update', $ulasan), ['rating' => 0, 'komentar' => ''])
            ->assertRedirect(route('warga.ulasan.edit', $ulasan))
            ->assertSessionHasErrors(['rating', 'komentar']);

        $this->assertDatabaseHas('ulasan_penanganan', ['id_ulasan' => $ulasan->id_ulasan, 'rating' => 2]);

        // Simpan perubahan valid
        $this->actingAs($warga)
            ->put(route('warga.ulasan.update', $ulasan), [
                'rating' => 4,
                'komentar' => 'Setelah dicek ulang, hasilnya sudah baik.',
            ])
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('ulasan_penanganan', [
            'id_ulasan' => $ulasan->id_ulasan,
            'rating' => 4,
            'komentar' => 'Setelah dicek ulang, hasilnya sudah baik.',
        ]);
    }

    public function test_warga_dapat_menghapus_ulasan_miliknya_dan_laporan_kembali_siap_diulas(): void
    {
        $warga = User::factory()->warga()->create();
        $laporan = Laporan::factory()->selesai()->create(['id_pelapor' => $warga->id_user]);
        $ulasan = UlasanPenanganan::factory()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_warga' => $warga->id_user,
        ]);

        $this->actingAs($warga)
            ->delete(route('warga.ulasan.destroy', $ulasan))
            ->assertRedirect(route('warga.ulasan.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('ulasan_penanganan', ['id_ulasan' => $ulasan->id_ulasan]);

        // Laporan bisa diulas lagi
        $this->actingAs($warga)
            ->get(route('warga.ulasan.index'))
            ->assertOk()
            ->assertSee(route('warga.ulasan.create', $laporan), false);
    }

    public function test_warga_tidak_dapat_mengubah_atau_menghapus_ulasan_milik_warga_lain(): void
    {
        $pemilik = User::factory()->warga()->create();
        $wargaLain = User::factory()->warga()->create();
        $laporan = Laporan::factory()->selesai()->create(['id_pelapor' => $pemilik->id_user]);
        $ulasan = UlasanPenanganan::factory()->create([
            'id_laporan' => $laporan->id_laporan,
            'id_warga' => $pemilik->id_user,
            'rating' => 3,
        ]);

        $this->actingAs($wargaLain)->get(route('warga.ulasan.edit', $ulasan))->assertForbidden();
        $this->actingAs($wargaLain)
            ->put(route('warga.ulasan.update', $ulasan), ['rating' => 1, 'komentar' => 'Diubah orang lain.'])
            ->assertForbidden();
        $this->actingAs($wargaLain)->delete(route('warga.ulasan.destroy', $ulasan))->assertForbidden();

        $this->assertDatabaseHas('ulasan_penanganan', ['id_ulasan' => $ulasan->id_ulasan, 'rating' => 3]);

        // Admin & petugas juga tidak boleh lewat route warga
        foreach ([User::factory()->admin()->create(), User::factory()->petugas()->create()] as $bukanWarga) {
            $this->actingAs($bukanWarga)->get(route('warga.ulasan.edit', $ulasan))->assertForbidden();
            $this->actingAs($bukanWarga)->delete(route('warga.ulasan.destroy', $ulasan))->assertForbidden();
        }

        // Tamu diarahkan ke login
        auth()->logout();
        $this->get(route('warga.ulasan.edit', $ulasan))->assertRedirect(route('login'));
    }

    public function test_admin_dapat_melihat_daftar_pencarian_filter_rating_paginasi_dan_detail_ulasan(): void
    {
        $admin = User::factory()->admin()->create();
        $wargaSatu = User::factory()->warga()->create(['name' => 'Rina Pelapor']);
        $wargaDua = User::factory()->warga()->create(['name' => 'Doni Pelapor']);

        $laporanSatu = Laporan::factory()->selesai()->create([
            'id_pelapor' => $wargaSatu->id_user,
            'judul' => 'Drainase Jalan Cihampelas',
        ]);
        $laporanDua = Laporan::factory()->selesai()->create([
            'id_pelapor' => $wargaDua->id_user,
            'judul' => 'PJU Mati Taman Sari',
        ]);

        $ulasanBagus = UlasanPenanganan::factory()->create([
            'id_laporan' => $laporanSatu->id_laporan,
            'id_warga' => $wargaSatu->id_user,
            'rating' => 5,
            'komentar' => 'Saluran air lancar kembali, kerja petugas mantap.',
        ]);

        UlasanPenanganan::factory()->create([
            'id_laporan' => $laporanDua->id_laporan,
            'id_warga' => $wargaDua->id_user,
            'rating' => 2,
            'komentar' => 'Perbaikan lampu terlalu lama baru dikerjakan.',
        ]);

        // Daftar & rata-rata rating (5 + 2) / 2 = 3.50
        $this->actingAs($admin)
            ->get(route('admin.ulasan.index'))
            ->assertOk()
            ->assertSee('3.50')
            ->assertSee('Rina Pelapor')
            ->assertSee('Doni Pelapor')
            ->assertSee(route('admin.ulasan.show', $ulasanBagus), false);

        // Filter rating
        $this->actingAs($admin)
            ->get(route('admin.ulasan.index', ['rating' => 5]))
            ->assertOk()
            ->assertSee('Drainase Jalan Cihampelas')
            ->assertDontSee('PJU Mati Taman Sari');

        // Pencarian berdasarkan nomor tiket
        $this->actingAs($admin)
            ->get(route('admin.ulasan.index', ['cari' => $laporanSatu->nomor_tiket]))
            ->assertOk()
            ->assertSee('Drainase Jalan Cihampelas')
            ->assertDontSee('PJU Mati Taman Sari');

        // Detail ulasan
        $this->actingAs($admin)
            ->get(route('admin.ulasan.show', $ulasanBagus))
            ->assertOk()
            ->assertSee($laporanSatu->nomor_tiket)
            ->assertSee('Drainase Jalan Cihampelas')
            ->assertSee('Rina Pelapor')
            ->assertSee('Saluran air lancar kembali, kerja petugas mantap.');

        // Paginasi menjaga query string (> 10 item rating 5)
        UlasanPenanganan::factory()->count(11)->create([
            'rating' => 5,
            'komentar' => 'Ulasan positif layanan kota sangat baik.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.ulasan.index', [
            'rating' => 5,
            'cari' => 'layanan',
        ]));

        $response->assertOk();
        $this->assertStringContainsString('rating=5', $response->getContent());
        $this->assertStringContainsString('cari=layanan', $response->getContent());
        $this->assertStringContainsString('page=2', $response->getContent());
    }

    // ---- Aspirasi & Saran (Warga) ----

    public function test_warga_dapat_mengirim_melihat_daftar_filter_dan_detail_aspirasi_serta_ditolak_akses_milik_lain(): void
    {
        $warga = User::factory()->warga()->create();
        $wargaLain = User::factory()->warga()->create();
        $wilayah = Wilayah::factory()->kelurahan()->create(['nama_wilayah' => 'Kelurahan Lebak Gede']);

        // Form buat aspirasi
        $this->actingAs($warga)
            ->get(route('warga.aspirasi.create'))
            ->assertOk()
            ->assertSee('Kirim Aspirasi &amp; Saran', false)
            ->assertSee('Kelurahan Lebak Gede');

        // Validasi gagal (termasuk wilayah berupa kecamatan, bukan kelurahan)
        $kecamatan = Wilayah::factory()->create([
            'tingkat' => Wilayah::TINGKAT_KECAMATAN,
            'id_induk' => null,
        ]);

        $this->actingAs($warga)
            ->post(route('warga.aspirasi.store'), [
                'judul' => '',
                'jenis' => 'JenisNgawur',
                'id_wilayah' => $kecamatan->id_wilayah,
                'isi' => 'Singkat',
            ])
            ->assertSessionHasErrors(['judul', 'jenis', 'id_wilayah', 'isi']);

        $this->assertDatabaseCount('aspirasi_saran', 0);

        // Kirim aspirasi valid
        $this->actingAs($warga)
            ->post(route('warga.aspirasi.store'), [
                'judul' => 'Usulan Jalur Sepeda Aman',
                'jenis' => AspirasiSaran::JENIS_USULAN_FASILITAS,
                'id_wilayah' => $wilayah->id_wilayah,
                'isi' => 'Mohon dibuatkan pembatas jalur sepeda di sepanjang jalan utama kampus.',
            ])
            ->assertRedirect(route('warga.aspirasi.index'))
            ->assertSessionHas('sukses');

        $aspirasiWarga = AspirasiSaran::firstOrFail();
        $this->assertSame($warga->id_user, (int) $aspirasiWarga->id_warga);
        $this->assertSame(AspirasiSaran::STATUS_BARU, $aspirasiWarga->status);

        $aspirasiDitanggapi = AspirasiSaran::factory()->selesai()->create([
            'id_warga' => $warga->id_user,
            'judul' => 'Penambahan Bangku Taman Kota',
            'tanggapan_admin' => 'Bangku taman baru sudah dipasang minggu ini.',
        ]);

        $aspirasiMilikLain = AspirasiSaran::factory()->baru()->create([
            'id_warga' => $wargaLain->id_user,
            'judul' => 'Aspirasi Rahasia Warga Lain',
        ]);

        // Index hanya milik sendiri + filter status + pencarian
        $this->actingAs($warga)
            ->get(route('warga.aspirasi.index'))
            ->assertOk()
            ->assertSee('Usulan Jalur Sepeda Aman')
            ->assertSee('Penambahan Bangku Taman Kota')
            ->assertDontSee('Aspirasi Rahasia Warga Lain');

        $this->actingAs($warga)
            ->get(route('warga.aspirasi.index', ['status' => AspirasiSaran::STATUS_SELESAI]))
            ->assertOk()
            ->assertSee('Penambahan Bangku Taman Kota')
            ->assertDontSee('Usulan Jalur Sepeda Aman');

        // Detail aspirasi milik sendiri menampilkan tanggapan resmi admin
        $this->actingAs($warga)
            ->get(route('warga.aspirasi.show', $aspirasiDitanggapi))
            ->assertOk()
            ->assertSee('Penambahan Bangku Taman Kota')
            ->assertSee('Bangku taman baru sudah dipasang minggu ini.');

        // Detail aspirasi warga lain ditolak 403
        $this->actingAs($warga)
            ->get(route('warga.aspirasi.show', $aspirasiMilikLain))
            ->assertForbidden();
    }

    // ---- Aspirasi & Saran (Admin) ----

    public function test_admin_dapat_mengelola_menanggapi_dan_menghapus_aspirasi_saran(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Fie Admin']);
        $warga = User::factory()->warga()->create(['name' => 'Siti Pengusul']);

        $aspirasiBaru = AspirasiSaran::factory()->baru()->create([
            'id_warga' => $warga->id_user,
            'judul' => 'Saran Lampu Taman Tenaga Surya',
            'isi' => 'Gunakan panel surya untuk penerangan taman kota agar lebih hemat energi.',
        ]);

        $aspirasiSelesai = AspirasiSaran::factory()->selesai()->create([
            'judul' => 'Pengadaan Tempat Sampah Terpilah',
        ]);

        // Index + ringkasan status + filter + pencarian
        $this->actingAs($admin)
            ->get(route('admin.aspirasi.index'))
            ->assertOk()
            ->assertSee('Saran Lampu Taman Tenaga Surya')
            ->assertSee('Pengadaan Tempat Sampah Terpilah')
            ->assertSee('Siti Pengusul')
            ->assertViewHas('ringkasanStatus', [
                'total' => 2,
                'baru' => 1,
                'ditinjau' => 0,
                'ditindaklanjuti' => 0,
                'selesai' => 1,
            ]);

        $this->actingAs($admin)
            ->get(route('admin.aspirasi.index', ['status' => AspirasiSaran::STATUS_BARU, 'cari' => 'Surya']))
            ->assertOk()
            ->assertSee('Saran Lampu Taman Tenaga Surya')
            ->assertDontSee('Pengadaan Tempat Sampah Terpilah');

        // Detail
        $this->actingAs($admin)
            ->get(route('admin.aspirasi.show', $aspirasiBaru))
            ->assertOk()
            ->assertSee('Saran Lampu Taman Tenaga Surya')
            ->assertSee('Siti Pengusul');

        // Validasi tanggapan gagal
        $this->actingAs($admin)
            ->put(route('admin.aspirasi.update', $aspirasiBaru), [
                'status' => 'StatusSalah',
                'tanggapan_admin' => 'Ok',
            ])
            ->assertSessionHasErrors(['status', 'tanggapan_admin']);

        // Update status & simpan tanggapan resmi
        $this->actingAs($admin)
            ->put(route('admin.aspirasi.update', $aspirasiBaru), [
                'status' => AspirasiSaran::STATUS_DITINDAKLANJUTI,
                'tanggapan_admin' => 'Usulan panel surya sudah diteruskan ke Dinas Penerangan Jalan untuk dikaji.',
            ])
            ->assertRedirect(route('admin.aspirasi.show', $aspirasiBaru))
            ->assertSessionHas('sukses');

        $aspirasiBaru->refresh();
        $this->assertSame(AspirasiSaran::STATUS_DITINDAKLANJUTI, $aspirasiBaru->status);
        $this->assertSame($admin->id_user, (int) $aspirasiBaru->id_admin_penanggap);
        $this->assertNotNull($aspirasiBaru->ditanggapi_pada);

        // Hapus aspirasi
        $this->actingAs($admin)
            ->delete(route('admin.aspirasi.destroy', $aspirasiSelesai))
            ->assertRedirect(route('admin.aspirasi.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('aspirasi_saran', [
            'id_aspirasi' => $aspirasiSelesai->id_aspirasi,
        ]);
    }

    // ---- Pembatasan Akses Role ----

    public function test_pembatasan_akses_guest_petugas_warga_dan_admin_pada_seluruh_route_pbi_11(): void
    {
        $warga = User::factory()->warga()->create();
        $admin = User::factory()->admin()->create();
        $petugas = User::factory()->petugas()->create();

        $laporanSelesai = Laporan::factory()->selesai()->create(['id_pelapor' => $warga->id_user]);
        $ulasan = UlasanPenanganan::factory()->create([
            'id_laporan' => $laporanSelesai->id_laporan,
            'id_warga' => $warga->id_user,
        ]);
        $aspirasi = AspirasiSaran::factory()->create(['id_warga' => $warga->id_user]);

        $ruteWargaGet = [
            route('warga.ulasan.index'),
            route('warga.ulasan.create', $laporanSelesai),
            route('warga.aspirasi.index'),
            route('warga.aspirasi.create'),
            route('warga.aspirasi.show', $aspirasi),
        ];

        $ruteAdminGet = [
            route('admin.ulasan.index'),
            route('admin.ulasan.show', $ulasan),
            route('admin.aspirasi.index'),
            route('admin.aspirasi.show', $aspirasi),
        ];

        // Guest diarahkan ke login
        foreach ([...$ruteWargaGet, ...$ruteAdminGet] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post(route('warga.ulasan.store', $laporanSelesai), [])->assertRedirect(route('login'));
        $this->post(route('warga.aspirasi.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.aspirasi.update', $aspirasi), [])->assertRedirect(route('login'));
        $this->delete(route('admin.aspirasi.destroy', $aspirasi))->assertRedirect(route('login'));

        // Petugas ditolak 403 di semua route PBI-11
        foreach ([...$ruteWargaGet, ...$ruteAdminGet] as $url) {
            $this->actingAs($petugas)->get($url)->assertForbidden();
        }
        $this->actingAs($petugas)->post(route('warga.ulasan.store', $laporanSelesai), [])->assertForbidden();
        $this->actingAs($petugas)->post(route('warga.aspirasi.store'), [])->assertForbidden();
        $this->actingAs($petugas)->put(route('admin.aspirasi.update', $aspirasi), [])->assertForbidden();
        $this->actingAs($petugas)->delete(route('admin.aspirasi.destroy', $aspirasi))->assertForbidden();

        // Warga ditolak 403 di route Admin PBI-11
        foreach ($ruteAdminGet as $url) {
            $this->actingAs($warga)->get($url)->assertForbidden();
        }
        $this->actingAs($warga)->put(route('admin.aspirasi.update', $aspirasi), [])->assertForbidden();
        $this->actingAs($warga)->delete(route('admin.aspirasi.destroy', $aspirasi))->assertForbidden();

        // Admin ditolak 403 di route Warga PBI-11
        foreach ($ruteWargaGet as $url) {
            $this->actingAs($admin)->get($url)->assertForbidden();
        }
        $this->actingAs($admin)->post(route('warga.ulasan.store', $laporanSelesai), [])->assertForbidden();
        $this->actingAs($admin)->post(route('warga.aspirasi.store'), [])->assertForbidden();
    }
}
