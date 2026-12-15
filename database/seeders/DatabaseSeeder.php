<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $phone = env('SEED_ADMIN_PHONE');
        $password = env('SEED_ADMIN_PASSWORD');

        if (! $phone || ! $password) {
            $this->command?->warn('SEED_ADMIN_PHONE / SEED_ADMIN_PASSWORD not set: admin user not created.');
            return;
        }

        $hash = User::phoneHash($phone);
        $admin = User::where('telefon_hash', $hash)->first() ?? new User();
        $admin->fill(['nama' => 'Admin Masjid', 'telefon' => $phone, 'password' => $password, 'role' => 'admin', 'status' => 'aktif']);
        $admin->save();
    }
}