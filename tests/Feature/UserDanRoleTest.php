<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class UserDanRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menghasilkan_lima_akun_dan_aman_diulang(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertSame(5, User::count());
        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(2, User::where('role', 'petugas')->count());
        $this->assertSame(2, User::where('role', 'warga')->count());
    }

    public function test_state_factory_menghasilkan_role_yang_benar(): void
    {
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
        $this->assertTrue(User::factory()->petugas()->create()->isPetugas());
        $this->assertTrue(User::factory()->warga()->create()->isWarga());
        $this->assertTrue(User::factory()->create()->isWarga());
    }

    public function test_dashboard_route_per_role(): void
    {
        $this->assertSame('admin.dashboard', User::factory()->admin()->make()->dashboardRoute());
        $this->assertSame('petugas.dashboard', User::factory()->petugas()->make()->dashboardRoute());
        $this->assertSame('beranda', User::factory()->warga()->make()->dashboardRoute());
    }

    public function test_role_middleware(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])->get('/_uji-role', fn () => 'ok');
        if (! Route::has('login')) {
            Route::get('/_uji-login', fn () => 'login')->name('login');
        }
        Route::getRoutes()->refreshNameLookups();

        $this->actingAs(User::factory()->admin()->create())->get('/_uji-role')->assertOk();
        $this->actingAs(User::factory()->warga()->create())->get('/_uji-role')->assertForbidden();
        $this->actingAs(User::factory()->petugas()->create())->get('/_uji-role')->assertForbidden();

        auth()->logout();
        $this->get('/_uji-role')->assertRedirect(route('login'));
    }
}
