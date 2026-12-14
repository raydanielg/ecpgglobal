<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the primary administrator account for the ECPG GLOBAL dashboard.
     * Credentials are managed here so server deploys get a working admin login.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'info@ecpg.global'],
            [
                'name' => 'ECPG Admin',
                'password' => Hash::make('Hussein@2027'),
                'role' => User::ROLE_SUPER_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
