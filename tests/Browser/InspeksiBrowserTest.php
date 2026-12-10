<?php

namespace Tests\Browser;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class InspeksiBrowserTest extends DuskTestCase
{
    /**
     * Skenario E2E pengujian alur login petugas dan akses halaman inspeksi fasilitas.
     */
    public function testInspeksiPetugas(): void
    {
        if (! User::where('email', 'petugas@urbancare.test')->exists()) {
            $this->seed(UserSeeder::class);
        }

        $this->browse(function (Browser $browser) {
            $browser->logout()
                ->visit('/login')
                ->assertPathIs('/login')
                ->type('email', 'petugas@urbancare.test')
                ->type('password', 'password')
                ->press('Masuk')
                ->waitForLocation('/petugas/dashboard')
                ->visit('/petugas/inspeksi')
                ->assertPathIs('/petugas/inspeksi')
                ->assertSee('Inspeksi Fasilitas Kota');
        });
    }
}
