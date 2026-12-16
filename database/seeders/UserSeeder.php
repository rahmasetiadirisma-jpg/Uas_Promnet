<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Rumah Makan Kiara
        $admin = User::firstOrNew([
            'email' => 'admin@rumahmakankiara.test',
        ]);

        if (!$admin->exists) {
            $admin->name = 'Admin Rumah Makan Kiara';
            $admin->password = 'password';
        }

        $admin->forceFill([
            'role' => 'admin',
        ])->save();

        // Akun Pengunjung
        $user = User::firstOrNew([
            'email' => 'nadia@siperdu.test',
        ]);

        if (!$user->exists) {
            $user->name = 'Nadia Az Zahra';
            $user->password = 'password';
        }

        $user->forceFill([
            'role' => 'user',
        ])->save();
    }
}
