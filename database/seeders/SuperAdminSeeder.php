<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@scm.com'],
            [
                'name' => 'Super Admin SCM',
                'password' => Hash::make('SCMAdmin2026!'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
