<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Admin واحد فقط =====
        User::updateOrCreate(
            ['email' => 'admin@cyberhub.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // ===== مستخدم عادي للاختبار =====
        User::updateOrCreate(
            ['email' => 'user@cyberhub.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('User@123'),
                'is_admin' => false,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin: admin@cyberhub.com / Admin@123');
        $this->command->info('✅ User: user@cyberhub.com / User@123');
    }
}