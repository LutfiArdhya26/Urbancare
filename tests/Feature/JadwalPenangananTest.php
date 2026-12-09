<?php

namespace Tests\Feature;

use App\Models\JadwalPenanganan;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use Database\Seeders\JadwalPenangananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPenangananTest extends TestCase
{
    use RefreshDatabase;

    private function petugas(): User
    {
        return User::factory()->petugas()->create();
    }

    public function test_petugas_dapat_melihat_daftar_pencarian_filter_dan_paginasi_jadwal_miliknya(): void
    {
        $petugasA = $this->petugas();
        $petugasB = $this->petugas();

        $laporanJalan = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugasA->id_user,
            'judul' => 'Perbaikan Aspal Jalan Braga',
        ]);
        $laporanLampu = Laporan::factory()->diproses()->create([
            'id_petugas' => $petugasA->id_user,
            'judul' => 'Penggantian Lampu PJU Asia Afrika',
        ]);
        $laporanMilikB = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugasB->id_user,
            'judul' => 'Tugas Khusus Petugas B',
        ]);

        $tanggalTarget = now()->addDays(5)->toDateString();

        JadwalPenanganan::factory()->count(10)->terjadwal()->create([
            'id_petugas' => $petugasA->id_user,
            'id_laporan' => $laporanJalan->id_laporan,
            'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
            'rencana_tindakan' => 'Penghamparan lapisan aspal hotmix jalan utama.',
        ]);

        JadwalPenanganan::factory()->count(2)->dikerjakan()->create([
            'id_petugas' => $petugasA->id_user,
            'id_laporan' => $laporanLampu->id_laporan,
            'tanggal_kunjungan' => $tanggalTarget,
            'rencana_tindakan' => 'Pemeriksaan jaringan panel kabel bawah tanah.',
        ]);

        // Jadwal milik Petugas B tidak boleh tampil pada daftar Petugas A.
        JadwalPenanganan::factory()->create([
            'id_petugas' => $petugasB->id_user,
            'id_laporan' => $laporanMilikB->id_laporan,
            'rencana_tindakan' => 'Rencana milik Petugas B.',
        ]);

        // Paginasi: 12 jadwal Petugas A terbagi 10 di halaman 1 dan 2 di halaman 2.
        $halamanSatu = $this->actingAs($petugasA)->get(route('petugas.jadwal.index'));
        $halamanSatu->assertOk()
            ->assertSee('Jadwal Penanganan')
            ->assertDontSee('Tugas Khusus Petugas B');
        $this->assertCount(10, $halamanSatu->viewData('daftarJadwal'));

        $halamanDua = $this->actingAs($petugasA)->get(route('petugas.jadwal.index', ['page' => 2]));
        $halamanDua->assertOk();
        $this->assertCount(2, $halamanDua->viewData('daftarJadwal'));

        // Pencarian berdasarkan judul laporan, nomor tiket, maupun rencana tindakan.
        $this->actingAs($petugasA)
            ->get(route('petugas.jadwal.index', ['cari' => 'Asia Afrika']))
            ->assertOk()
            ->assertSee('Penggantian Lampu PJU Asia Afrika')
            ->assertDontSee('Perbaikan Aspal Jalan Braga');

        $this->actingAs($petugasA)
            ->get(route('petugas.jadwal.index', ['cari' => $laporanLampu->nomor_tiket]))
            ->assertOk()
            ->assertSee('Penggantian Lampu PJU Asia Afrika')
            ->assertDontSee('Perbaikan Aspal Jalan Braga');

        $this->actingAs($petugasA)
            ->get(route('petugas.jadwal.index', ['cari' => 'panel kabel']))
            ->assertOk()
            ->assertSee('Penggantian Lampu PJU Asia Afrika')
            ->assertDontSee('Perbaikan Aspal Jalan Braga');

        // Filter berdasarkan status jadwal dan tanggal kunjungan.
        $this->actingAs($petugasA)
            ->get(route('petugas.jadwal.index', ['status' => JadwalPenanganan::STATUS_DIKERJAKAN]))
            ->assertOk()
            ->assertSee('Penggantian Lampu PJU Asia Afrika')
            ->assertDontSee('Perbaikan Aspal Jalan Braga');

        $this->actingAs($petugasA)
            ->get(route('petugas.jadwal.index', ['tanggal' => $tanggalTarget]))
            ->assertOk()
            ->assertSee('Penggantian Lampu PJU Asia Afrika')
            ->assertDontSee('Perbaikan Aspal Jalan Braga');
    }

    public function test_petugas_dapat_membuat_jadwal_dan_tampil_di_dashboard_petugas(): void
    {
        $petugas = $this->petugas();
        $laporan = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugas->id_user,
            'judul' => 'Perbaikan Trotoar Jalan Riau',
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.jadwal.create'))
            ->assertOk()
            ->assertSee('Buat Jadwal Penanganan')
            ->assertSee('Perbaikan Trotoar Jalan Riau');

        $tanggalKunjungan = now()->addDay()->toDateString();
        $estimasiSelesai = now()->addDays(2)->toDateString();

        $this->actingAs($petugas)
            ->post(route('petugas.jadwal.store'), [
                'id_laporan' => $laporan->id_laporan,
                'tanggal_kunjungan' => $tanggalKunjungan,
                'waktu_mulai' => '08:30',
                'estimasi_selesai' => $estimasiSelesai,
                'rencana_tindakan' => 'Pemasangan ulang paving block dan perataan pasir alas trotoar.',
                'status' => JadwalPenanganan::STATUS_TERJADWAL,
            ])
            ->assertRedirect(route('petugas.jadwal.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sukses');

        $jadwal = JadwalPenanganan::firstOrFail();
        $this->assertSame($petugas->id_user, (int) $jadwal->id_petugas);
        $this->assertSame($laporan->id_laporan, (int) $jadwal->id_laporan);
        $this->assertSame(JadwalPenanganan::STATUS_TERJADWAL, $jadwal->status);

        // Terintegrasi dengan widget Jadwal Terdekat pada Dashboard Petugas.
        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Jadwal Terdekat')
            ->assertSee('Perbaikan Trotoar Jalan Riau');
    }

    public function test_petugas_dapat_melihat_detail_mengubah_dan_menghapus_jadwal_miliknya(): void
    {
        $petugas = $this->petugas();
        $laporan = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugas->id_user,
            'judul' => 'Normalisasi Gorong-Gorong Cicendo',
        ]);

        $jadwal = JadwalPenanganan::factory()->terjadwal()->create([
            'id_petugas' => $petugas->id_user,
            'id_laporan' => $laporan->id_laporan,
            'rencana_tindakan' => 'Rencana awal pembersihan saluran.',
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.jadwal.show', $jadwal))
            ->assertOk()
            ->assertSee('Detail Jadwal Penanganan')
            ->assertSee('Normalisasi Gorong-Gorong Cicendo')
            ->assertSee('Rencana awal pembersihan saluran.');

        $this->actingAs($petugas)
            ->get(route('petugas.jadwal.edit', $jadwal))
            ->assertOk()
            ->assertSee('Ubah Jadwal Penanganan')
            ->assertSee('Rencana awal pembersihan saluran.');

        $tanggalBaru = now()->addDays(3)->toDateString();
        $estimasiBaru = now()->addDays(4)->toDateString();

        $this->actingAs($petugas)
            ->put(route('petugas.jadwal.update', $jadwal), [
                'id_laporan' => $laporan->id_laporan,
                'tanggal_kunjungan' => $tanggalBaru,
                'waktu_mulai' => '10:15:00',
                'estimasi_selesai' => $estimasiBaru,
                'rencana_tindakan' => 'Pengerukan sedimen lumpur menggunakan alat bantu pompa air.',
                'status' => JadwalPenanganan::STATUS_DIKERJAKAN,
            ])
            ->assertRedirect(route('petugas.jadwal.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('jadwal_penanganan', [
            'id_jadwal' => $jadwal->id_jadwal,
            'waktu_mulai' => '10:15',
            'rencana_tindakan' => 'Pengerukan sedimen lumpur menggunakan alat bantu pompa air.',
            'status' => JadwalPenanganan::STATUS_DIKERJAKAN,
        ]);

        $this->actingAs($petugas)
            ->delete(route('petugas.jadwal.destroy', $jadwal))
            ->assertRedirect(route('petugas.jadwal.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('jadwal_penanganan', [
            'id_jadwal' => $jadwal->id_jadwal,
        ]);
    }

    public function test_petugas_tidak_dapat_mengakses_atau_mengubah_jadwal_dan_laporan_petugas_lain(): void
    {
        $petugasA = $this->petugas();
        $petugasB = $this->petugas();

        $laporanMilikA = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugasA->id_user,
        ]);

        $jadwalMilikA = JadwalPenanganan::factory()->create([
            'id_petugas' => $petugasA->id_user,
            'id_laporan' => $laporanMilikA->id_laporan,
            'rencana_tindakan' => 'Jadwal resmi milik Petugas A.',
        ]);

        $this->actingAs($petugasB)->get(route('petugas.jadwal.show', $jadwalMilikA))->assertForbidden();
        $this->actingAs($petugasB)->get(route('petugas.jadwal.edit', $jadwalMilikA))->assertForbidden();

        $this->actingAs($petugasB)
            ->put(route('petugas.jadwal.update', $jadwalMilikA), [
                'id_laporan' => $laporanMilikA->id_laporan,
                'tanggal_kunjungan' => now()->toDateString(),
                'rencana_tindakan' => 'Percobaan ambil alih jadwal.',
                'status' => JadwalPenanganan::STATUS_DITUNDA,
            ])
            ->assertForbidden();

        $this->actingAs($petugasB)
            ->delete(route('petugas.jadwal.destroy', $jadwalMilikA))
            ->assertForbidden();

        // Petugas B juga tidak dapat membuat jadwal baru di atas laporan penugasan milik Petugas A.
        $this->actingAs($petugasB)
            ->post(route('petugas.jadwal.store'), [
                'id_laporan' => $laporanMilikA->id_laporan,
                'tanggal_kunjungan' => now()->addDay()->toDateString(),
                'rencana_tindakan' => 'Mencoba menjadwalkan laporan petugas lain.',
                'status' => JadwalPenanganan::STATUS_TERJADWAL,
            ])
            ->assertSessionHasErrors([
                'id_laporan' => 'Laporan yang dipilih tidak valid atau bukan penugasan Anda.',
            ]);
    }

    public function test_validasi_form_jadwal_menolak_input_kosong_dan_tanggal_salah_dengan_pesan_indonesia(): void
    {
        $petugas = $this->petugas();
        $laporan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugas->id_user]);

        // Field wajib kosong.
        $this->actingAs($petugas)
            ->post(route('petugas.jadwal.store'), [
                'id_laporan' => '',
                'tanggal_kunjungan' => '',
                'rencana_tindakan' => '',
                'status' => '',
            ])
            ->assertSessionHasErrors([
                'id_laporan' => 'Laporan penugasan wajib dipilih.',
                'tanggal_kunjungan' => 'Tanggal kunjungan wajib diisi.',
                'rencana_tindakan' => 'Rencana tindakan wajib diisi.',
                'status' => 'Status jadwal wajib dipilih.',
            ]);

        // Format tanggal/waktu salah, estimasi selesai sebelum tanggal kunjungan, dan status tidak valid.
        $this->actingAs($petugas)
            ->post(route('petugas.jadwal.store'), [
                'id_laporan' => $laporan->id_laporan,
                'tanggal_kunjungan' => '2026-12-15',
                'waktu_mulai' => '25:99',
                'estimasi_selesai' => '2026-12-10',
                'rencana_tindakan' => 'abc',
                'status' => 'StatusAneh',
            ])
            ->assertSessionHasErrors([
                'waktu_mulai' => 'Format waktu mulai harus JJ:MM (contoh: 08:30).',
                'estimasi_selesai' => 'Estimasi selesai tidak boleh sebelum tanggal kunjungan.',
                'rencana_tindakan' => 'Rencana tindakan minimal 5 karakter.',
                'status' => 'Status jadwal yang dipilih tidak valid.',
            ]);

        $this->assertDatabaseCount('jadwal_penanganan', 0);

        // Old input tetap dipertahankan saat terjadi error validasi.
        $this->actingAs($petugas)
            ->from(route('petugas.jadwal.create'))
            ->post(route('petugas.jadwal.store'), [
                'id_laporan' => $laporan->id_laporan,
                'tanggal_kunjungan' => 'tanggal-tidak-valid',
                'rencana_tindakan' => 'Rencana tindakan ini tetap tersimpan di old input.',
                'status' => JadwalPenanganan::STATUS_TERJADWAL,
            ])
            ->assertRedirect(route('petugas.jadwal.create'))
            ->assertSessionHasInput('rencana_tindakan', 'Rencana tindakan ini tetap tersimpan di old input.');
    }

    public function test_otorisasi_role_menolak_tamu_warga_dan_admin(): void
    {
        $jadwal = JadwalPenanganan::factory()->create();

        // Tamu diarahkan ke halaman login.
        $this->get(route('petugas.jadwal.index'))->assertRedirect(route('login'));
        $this->post(route('petugas.jadwal.store'), [])->assertRedirect(route('login'));
        $this->delete(route('petugas.jadwal.destroy', $jadwal))->assertRedirect(route('login'));

        // Warga dan Admin mendapat HTTP 403 Forbidden pada seluruh aksi CRUD.
        $payload = [
            'id_laporan' => $jadwal->id_laporan,
            'tanggal_kunjungan' => now()->toDateString(),
            'rencana_tindakan' => 'Rencana tidak sah dari role lain.',
            'status' => JadwalPenanganan::STATUS_TERJADWAL,
        ];

        foreach ([User::factory()->warga()->create(), User::factory()->admin()->create()] as $penggunaNonPetugas) {
            $this->actingAs($penggunaNonPetugas)->get(route('petugas.jadwal.index'))->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->get(route('petugas.jadwal.create'))->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->post(route('petugas.jadwal.store'), $payload)->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->get(route('petugas.jadwal.show', $jadwal))->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->get(route('petugas.jadwal.edit', $jadwal))->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->put(route('petugas.jadwal.update', $jadwal), $payload)->assertForbidden();
            $this->actingAs($penggunaNonPetugas)->delete(route('petugas.jadwal.destroy', $jadwal))->assertForbidden();
        }
    }

    public function test_validasi_hanya_menerima_laporan_milik_petugas_berstatus_ditugaskan_atau_diproses(): void
    {
        $petugas = $this->petugas();

        $laporanDitugaskan = Laporan::factory()->ditugaskan()->create(['id_petugas' => $petugas->id_user]);
        $laporanDiproses = Laporan::factory()->diproses()->create(['id_petugas' => $petugas->id_user]);
        $laporanDiverifikasi = Laporan::factory()->diverifikasi()->create(['id_petugas' => $petugas->id_user]);
        $laporanSelesai = Laporan::factory()->selesai()->create(['id_petugas' => $petugas->id_user]);

        $payloadDasar = [
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'rencana_tindakan' => 'Pemeriksaan dan perbaikan komponen fasilitas.',
            'status' => JadwalPenanganan::STATUS_TERJADWAL,
        ];

        // Store menolak laporan milik petugas sendiri yang berstatus selain Ditugaskan/Diproses.
        foreach ([$laporanDiverifikasi, $laporanSelesai] as $laporanTidakAktif) {
            $this->actingAs($petugas)
                ->post(route('petugas.jadwal.store'), array_merge($payloadDasar, [
                    'id_laporan' => $laporanTidakAktif->id_laporan,
                ]))
                ->assertSessionHasErrors([
                    'id_laporan' => 'Laporan yang dipilih tidak valid atau bukan penugasan Anda.',
                ]);
        }

        $jadwal = JadwalPenanganan::factory()->create([
            'id_petugas' => $petugas->id_user,
            'id_laporan' => $laporanDitugaskan->id_laporan,
        ]);

        // Update menolak penggantian id_laporan ke laporan lain yang berstatus selain Ditugaskan/Diproses.
        foreach ([$laporanDiverifikasi, $laporanSelesai] as $laporanTidakAktif) {
            $this->actingAs($petugas)
                ->put(route('petugas.jadwal.update', $jadwal), array_merge($payloadDasar, [
                    'id_laporan' => $laporanTidakAktif->id_laporan,
                ]))
                ->assertSessionHasErrors([
                    'id_laporan' => 'Laporan yang dipilih tidak valid atau bukan penugasan Anda.',
                ]);
        }

        // Update ke laporan lain milik petugas yang berstatus Diproses diterima.
        $this->actingAs($petugas)
            ->put(route('petugas.jadwal.update', $jadwal), array_merge($payloadDasar, [
                'id_laporan' => $laporanDiproses->id_laporan,
            ]))
            ->assertRedirect(route('petugas.jadwal.index'))
            ->assertSessionHasNoErrors();

        // Jika laporan yang sudah terikat pada jadwal berubah menjadi Selesai, jadwal tetap bisa diperbarui statusnya.
        $laporanDiproses->update(['id_status' => StatusLaporan::SELESAI]);

        $this->actingAs($petugas)
            ->put(route('petugas.jadwal.update', $jadwal->fresh()), array_merge($payloadDasar, [
                'id_laporan' => $laporanDiproses->id_laporan,
                'status' => JadwalPenanganan::STATUS_SELESAI,
            ]))
            ->assertRedirect(route('petugas.jadwal.index'))
            ->assertSessionHasNoErrors();
    }

    public function test_pencarian_alamat_berakhiran_angka_tidak_salah_mendeteksi_id_laporan(): void
    {
        $petugas = $this->petugas();

        $laporanPertama = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugas->id_user,
            'judul' => 'Perbaikan Taman Merdeka',
            'alamat_lokasi' => 'Jl. Merdeka Raya',
        ]);

        $laporanKedua = Laporan::factory()->ditugaskan()->create([
            'id_petugas' => $petugas->id_user,
            'judul' => 'Perbaikan Drainase Siliwangi',
            'alamat_lokasi' => 'Jl. Siliwangi No. '.$laporanPertama->id_laporan,
        ]);

        JadwalPenanganan::factory()->create([
            'id_petugas' => $petugas->id_user,
            'id_laporan' => $laporanPertama->id_laporan,
            'rencana_tindakan' => 'Pemangkasan dahan pohon taman kota.',
        ]);

        JadwalPenanganan::factory()->create([
            'id_petugas' => $petugas->id_user,
            'id_laporan' => $laporanKedua->id_laporan,
            'rencana_tindakan' => 'Pembersihan endapan lumpur drainase.',
        ]);

        // Kata kunci alamat berakhiran angka tidak boleh menarik laporan pertama berdasarkan id_laporan.
        $this->actingAs($petugas)
            ->get(route('petugas.jadwal.index', ['cari' => 'Jl. Siliwangi No. '.$laporanPertama->id_laporan]))
            ->assertOk()
            ->assertSee('Perbaikan Drainase Siliwangi')
            ->assertDontSee('Perbaikan Taman Merdeka');

        // Pencarian dengan format nomor tiket resmi URB-YYYY-NNNN tetap akurat menemukan laporan pertama.
        $this->actingAs($petugas)
            ->get(route('petugas.jadwal.index', ['cari' => $laporanPertama->nomor_tiket]))
            ->assertOk()
            ->assertSee('Perbaikan Taman Merdeka')
            ->assertDontSee('Perbaikan Drainase Siliwangi');
    }

    public function test_seeder_jadwal_penanganan_menghasilkan_data_valid_dan_aman_diulang(): void
    {
        $this->seed(JadwalPenangananSeeder::class);
        $this->seed(JadwalPenangananSeeder::class);

        $this->assertSame(3, JadwalPenanganan::count());
        $this->assertNotNull(JadwalPenanganan::first()->laporan);
        $this->assertTrue(JadwalPenanganan::first()->petugas->isPetugas());
    }
}
