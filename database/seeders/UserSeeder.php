<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin UrbanCare', 'admin@urbancare.test', '081200000001', User::ROLE_ADMIN],
            ['Andi Setiawan', 'petugas@urbancare.test', '081200000002', User::ROLE_PETUGAS],
            ['Rudi Hartono', 'petugas2@urbancare.test', '081200000003', User::ROLE_PETUGAS],
            ['Budi Santoso', 'warga@urbancare.test', '081200000004', User::ROLE_WARGA],
            ['Sari Wulandari', 'warga2@urbancare.test', '081200000005', User::ROLE_WARGA],
        ];

        foreach ($akun as [$nama, $email, $noHp, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'no_hp' => $noHp, 'password' => 'password', 'role' => $role],
            );
        }
    }
}
