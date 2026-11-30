<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ecocycle.test'],
            [
                'name' => 'Administrator EcoCycle',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@ecocycle.test'],
            [
                'name' => 'Pengguna Demo',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
