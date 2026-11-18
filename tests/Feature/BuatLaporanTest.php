<?php

namespace Tests\Feature;

use App\Models\FasilitasKota;
use App\Models\KategoriMasalah;
use App\Models\Lampiran;
use App\Models\Laporan;
use App\Models\StatusLaporan;
use App\Models\User;
use App\Models\Wilayah;
use Database\Seeders\StatusLaporanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuatLaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $warga;

    private Wilayah $kecamatan;

    private Wilayah $kelurahan;

    private KategoriMasalah $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(StatusLaporanSeeder::class);

        $this->warga = User::factory()->warga()->create();
        $this->kecamatan = Wilayah::factory()->create();
        $this->kelurahan = Wilayah::factory()->kelurahan($this->kecamatan)->create();
        $this->kategori = KategoriMasalah::factory()->create();
    }

    private function foto(string $nama = 'foto.jpg', int $kb = 100)
    {
        if (extension_loaded('gd')) {
            return UploadedFile::fake()->image($nama)->size($kb);
        }

        return UploadedFile::fake()->create($nama, $kb, 'image/jpeg');
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'judul' => 'Lubang besar di jalan utama',
            'id_kategori' => $this->kategori->id_kategori,
            'id_kecamatan' => $this->kecamatan->id_wilayah,
            'id_wilayah' => $this->kelurahan->id_wilayah,
            'deskripsi' => 'Lubang di badan jalan cukup dalam dan membahayakan pengendara motor.',
            'alamat_lokasi' => 'Jl. Contoh No. 1',
            'foto' => [$this->foto('a.jpg'), $this->foto('b.jpg')],
        ], $override);
    }

    public function test_warga_membuka_form_buat_laporan(): void
    {
        $this->actingAs($this->warga)
            ->get(route('warga.laporan.create'))
            ->assertOk()
            ->assertSee('Kirim Laporan');
    }

    public function test_warga_berhasil_mengirim_laporan_dengan_dua_foto(): void
    {
        $respons = $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data());

        $laporan = Laporan::firstOrFail();

        $respons->assertRedirect(route('warga.laporan.index'))
            ->assertSessionHas('sukses', 'Laporan '.$laporan->nomor_tiket.' berhasil dikirim dan menunggu verifikasi admin.');

        $this->assertSame($this->warga->id_user, $laporan->id_pelapor);
        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->id_status);
        $this->assertSame('Lubang besar di jalan utama', $laporan->judul);
        $this->assertSame(2, $laporan->lampiran()->count());

        foreach ($laporan->lampiran as $lampiran) {
            $this->assertSame(Lampiran::JENIS_KERUSAKAN, $lampiran->jenis);
            $this->assertStringStartsWith('laporan/'.$laporan->id_laporan.'/', $lampiran->file_path);
            Storage::disk('public')->assertExists($lampiran->file_path);
        }
    }

    public function test_fasilitas_dan_koordinat_opsional_tersimpan(): void
    {
        $fasilitas = FasilitasKota::factory()->create(['id_wilayah' => $this->kelurahan->id_wilayah]);

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'id_fasilitas' => $fasilitas->id_fasilitas,
                'latitude' => '-6.8915',
                'longitude' => '107.6107',
            ]))
            ->assertRedirect(route('warga.laporan.index'));

        $laporan = Laporan::firstOrFail();
        $this->assertSame($fasilitas->id_fasilitas, $laporan->id_fasilitas);
        $this->assertNotNull($laporan->latitude);
        $this->assertNotNull($laporan->longitude);
    }

    public function test_status_dan_kolom_admin_dari_request_diabaikan(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'id_status' => StatusLaporan::SELESAI,
                'id_petugas' => $petugas->id_user,
                'id_pelapor' => User::factory()->warga()->create()->id_user,
                'alasan_penolakan' => 'diisi paksa',
            ]))
            ->assertRedirect(route('warga.laporan.index'));

        $laporan = Laporan::firstOrFail();
        $this->assertSame(StatusLaporan::MENUNGGU_VERIFIKASI, (int) $laporan->id_status);
        $this->assertNull($laporan->id_petugas);
        $this->assertNull($laporan->id_prioritas);
        $this->assertNull($laporan->id_unit);
        $this->assertNull($laporan->alasan_penolakan);
        $this->assertSame($this->warga->id_user, $laporan->id_pelapor);
    }

    public function test_tanpa_foto_ditolak(): void
    {
        $data = $this->data();
        unset($data['foto']);

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $data)
            ->assertSessionHasErrors('foto');

        $this->assertSame(0, Laporan::count());
    }

    public function test_empat_foto_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'foto' => [$this->foto('1.jpg'), $this->foto('2.jpg'), $this->foto('3.jpg'), $this->foto('4.jpg')],
            ]))
            ->assertSessionHasErrors('foto');

        $this->assertSame(0, Laporan::count());
    }

    public function test_file_pdf_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'foto' => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')],
            ]))
            ->assertSessionHasErrors('foto.0');

        $this->assertSame(0, Laporan::count());
    }

    public function test_foto_lebih_dari_2_mb_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'foto' => [$this->foto('besar.jpg', 3000)],
            ]))
            ->assertSessionHasErrors('foto.0');

        $this->assertSame(0, Laporan::count());
    }

    public function test_kelurahan_berupa_kecamatan_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'id_wilayah' => $this->kecamatan->id_wilayah,
            ]))
            ->assertSessionHasErrors('id_wilayah');

        $this->assertSame(0, Laporan::count());
    }

    public function test_kelurahan_di_luar_kecamatan_terpilih_ditolak(): void
    {
        $kelurahanLain = Wilayah::factory()->kelurahan()->create();

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'id_wilayah' => $kelurahanLain->id_wilayah,
            ]))
            ->assertSessionHasErrors('id_wilayah');
    }

    public function test_fasilitas_di_kelurahan_lain_ditolak(): void
    {
        $fasilitasLain = FasilitasKota::factory()->create();

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data([
                'id_fasilitas' => $fasilitasLain->id_fasilitas,
            ]))
            ->assertSessionHasErrors('id_fasilitas');

        $this->assertSame(0, Laporan::count());
    }

    public function test_koordinat_harus_berpasangan_dan_dalam_rentang(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data(['latitude' => '-6.89']))
            ->assertSessionHasErrors('longitude');

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data(['latitude' => '95', 'longitude' => '107']))
            ->assertSessionHasErrors('latitude');

        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data(['latitude' => '10', 'longitude' => '200']))
            ->assertSessionHasErrors('longitude');
    }

    public function test_deskripsi_terlalu_pendek_ditolak(): void
    {
        $this->actingAs($this->warga)
            ->post(route('warga.laporan.store'), $this->data(['deskripsi' => 'terlalu pendek']))
            ->assertSessionHasErrors('deskripsi');
    }

    public function test_laporan_saya_hanya_menampilkan_laporan_milik_sendiri(): void
    {
        Laporan::factory()->create(['id_pelapor' => $this->warga->id_user, 'judul' => 'Laporan Milik Saya']);
        Laporan::factory()->create(['judul' => 'Laporan Orang Lain']);

        $this->actingAs($this->warga)
            ->get(route('warga.laporan.index'))
            ->assertOk()
            ->assertSee('Laporan Milik Saya')
            ->assertDontSee('Laporan Orang Lain');
    }

    public function test_laporan_saya_kosong_menampilkan_tombol_buat_laporan_pertama(): void
    {
        $this->actingAs($this->warga)
            ->get(route('warga.laporan.index'))
            ->assertOk()
            ->assertSee('Buat Laporan Pertama');
    }

    public function test_filter_status_bekerja(): void
    {
        Laporan::factory()->create(['id_pelapor' => $this->warga->id_user, 'judul' => 'Masih Menunggu']);
        Laporan::factory()->ditolak()->create(['id_pelapor' => $this->warga->id_user, 'judul' => 'Sudah Ditolak']);

        $this->actingAs($this->warga)
            ->get(route('warga.laporan.index', ['status' => StatusLaporan::DITOLAK]))
            ->assertOk()
            ->assertSee('Sudah Ditolak')
            ->assertDontSee('Masih Menunggu');
    }

    public function test_laporan_saya_dipaginasi_sepuluh_per_halaman(): void
    {
        Laporan::factory()->count(12)->create(['id_pelapor' => $this->warga->id_user]);

        $this->actingAs($this->warga)
            ->get(route('warga.laporan.index'))
            ->assertOk()
            ->assertViewHas('daftarLaporan', fn ($daftar) => $daftar->count() === 10 && $daftar->total() === 12);
    }

    public function test_admin_dan_petugas_tidak_boleh_mengakses(): void
    {
        foreach ([User::factory()->admin()->create(), User::factory()->petugas()->create()] as $pengguna) {
            $this->actingAs($pengguna)->get(route('warga.laporan.index'))->assertForbidden();
            $this->actingAs($pengguna)->get(route('warga.laporan.create'))->assertForbidden();
            $this->actingAs($pengguna)->post(route('warga.laporan.store'), $this->data())->assertForbidden();
        }

        $this->assertSame(0, Laporan::count());
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('warga.laporan.index'))->assertRedirect(route('login'));
        $this->get(route('warga.laporan.create'))->assertRedirect(route('login'));
        $this->post(route('warga.laporan.store'), $this->data())->assertRedirect(route('login'));
    }
}
