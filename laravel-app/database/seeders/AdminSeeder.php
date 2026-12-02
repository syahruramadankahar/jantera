<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun Admin sistem JANTERA.
     *
     * Credential dibaca dari environment variable jika tersedia,
     * dengan fallback ke nilai default untuk environment lokal/testing.
     *
     * PERINGATAN: Jangan commit credential nyata ke repository.
     * Gunakan .env untuk mengatur credential di production.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@jantera.local')],
            [
                'name'      => 'Administrator JANTERA',
                'password'  => env('ADMIN_PASSWORD', 'Admin@Jantera2026!'),
                'role'      => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}

