<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Urutan seeder penting untuk memastikan foreign key terpenuhi:
     * 1. AdminSeeder   — buat akun admin (tidak butuh foreign key)
     * 2. PerawatSeeder — buat akun perawat (tidak butuh foreign key)
     * 3. PatientSeeder — buat data pasien dummy
     *
     * ExaminationSeeder dan QueueSeeder dapat ditambahkan kemudian
     * setelah struktur view dan Livewire siap diuji.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PerawatSeeder::class,
            PatientSeeder::class,
            SimulationQueueSeeder::class,
        ]);
    }
}
