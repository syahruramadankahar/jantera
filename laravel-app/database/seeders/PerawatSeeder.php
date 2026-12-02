<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PerawatSeeder extends Seeder
{
    /**
     * Seed akun Perawat demo untuk environment lokal/testing.
     *
     * Semua nama adalah data dummy/fiktif.
     * Password disimpan menggunakan hashing Laravel (bcrypt).
     */
    public function run(): void
    {
        $perawatData = [
            [
                'name'      => 'Sari Dewi',
                'email'     => 'sari.demo@jantera.local',
                'password'  => 'Perawat@Demo2026!',
                'role'      => User::ROLE_PERAWAT,
                'is_active' => true,
            ],
            [
                'name'      => 'Budi Santoso',
                'email'     => 'budi.demo@jantera.local',
                'password'  => 'Perawat@Demo2026!',
                'role'      => User::ROLE_PERAWAT,
                'is_active' => true,
            ],
            [
                'name'      => 'Rina Kusuma (Nonaktif)',
                'email'     => 'rina.demo@jantera.local',
                'password'  => 'Perawat@Demo2026!',
                'role'      => User::ROLE_PERAWAT,
                'is_active' => false, // Contoh akun nonaktif
            ],
        ];

        foreach ($perawatData as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}

