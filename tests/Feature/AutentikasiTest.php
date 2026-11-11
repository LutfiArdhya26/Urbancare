<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    private function dataRegistrasi(array $timpa = []): array
    {
        return array_merge([
            'name' => 'Warga Baru',
            'email' => 'baru@urbancare.test',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $timpa);
    }

    public function test_halaman_login_dan_registrasi_bisa_dibuka_tamu(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke UrbanCare');
        $this->get('/register')->assertOk()->assertSee('Daftar Akun Warga');
    }

    public function test_registrasi_sukses_membuat_warga_dan_langsung_login(): void
    {
        $this->post('/register', $this->dataRegistrasi())->assertRedirect(route('beranda'));

        $user = User::where('email', 'baru@urbancare.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('warga', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registrasi_mengabaikan_role_dari_request(): void
    {
        $this->post('/register', $this->dataRegistrasi(['role' => 'admin']));

        $this->assertSame('warga', User::where('email', 'baru@urbancare.test')->value('role'));
    }

    public function test_registrasi_email_duplikat_ditolak(): void
    {
        User::factory()->create(['email' => 'baru@urbancare.test']);

        $this->from('/register')->post('/register', $this->dataRegistrasi())
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan.']);
    }

    public function test_registrasi_password_tidak_cocok_ditolak(): void
    {
        $this->post('/register', $this->dataRegistrasi(['password_confirmation' => 'lain-lain']))
            ->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi tidak cocok.']);

        $this->assertGuest();
    }

    public function test_registrasi_no_hp_huruf_ditolak(): void
    {
        $this->post('/register', $this->dataRegistrasi(['no_hp' => '0812abc7890']))
            ->assertSessionHasErrors('no_hp');

        $this->assertDatabaseMissing('users', ['email' => 'baru@urbancare.test']);
    }

    public function test_registrasi_no_hp_terlalu_pendek_ditolak(): void
    {
        $this->post('/register', $this->dataRegistrasi(['no_hp' => '08123']))
            ->assertSessionHasErrors(['no_hp' => 'Nomor HP harus terdiri dari 10 sampai 15 digit.']);
    }

    public function test_login_mengarahkan_sesuai_role(): void
    {
        $kasus = [
            'admin' => '/admin/dashboard',
            'petugas' => '/petugas/dashboard',
            'warga' => '/',
        ];

        foreach ($kasus as $role => $tujuan) {
            $user = User::factory()->$role()->create();

            $this->post('/login', ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect($tujuan);

            $this->assertAuthenticatedAs($user);
            $this->post('/logout');
        }
    }

    public function test_login_salah_menampilkan_pesan_dan_mengisi_ulang_email(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau password salah.'])
            ->assertSessionHasInput('email', $user->email);

        $this->assertGuest();
    }

    public function test_email_tidak_terdaftar_mendapat_pesan_yang_sama(): void
    {
        $this->post('/login', ['email' => 'tidakada@urbancare.test', 'password' => 'apa-saja'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
    }

    public function test_percobaan_login_keenam_dalam_semenit_diblokir(): void
    {
        $user = User::factory()->create();
        RateLimiter::clear(strtolower($user->email).'|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        // Percobaan ke-6 diblokir, walau kata sandinya benar.
        $respons = $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $respons->assertSessionHasErrors('email');
        $this->assertStringStartsWith(
            'Terlalu banyak percobaan masuk. Coba lagi dalam',
            session('errors')->first('email'),
        );
        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi_dan_kembali_ke_beranda(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('beranda'));

        $this->assertGuest();
    }

    public function test_user_login_membuka_halaman_tamu_diarahkan_ke_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/login')->assertRedirect('/admin/dashboard');
        $this->actingAs(User::factory()->petugas()->create())->get('/register')->assertRedirect('/petugas/dashboard');
        $this->actingAs(User::factory()->warga()->create())->get('/login')->assertRedirect('/');
    }

    public function test_tamu_membuka_halaman_terproteksi_diarahkan_ke_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/petugas/dashboard')->assertRedirect('/login');
    }

    public function test_tombol_keluar_tampil_di_layout_setelah_login(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin/dashboard')
            ->assertSee('Keluar');
    }
}
