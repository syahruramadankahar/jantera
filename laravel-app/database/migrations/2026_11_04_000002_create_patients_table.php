<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel pasien menggunakan data sintetis/dummy.
     * Tidak ada NIK nyata, tidak ada nama pasien nyata.
     * patient_code adalah identifier internal sistem.
     * masked_nik adalah representasi tersamar untuk keperluan identifikasi
     * antarmuka (bukan NIK asli).
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // Kode unik pasien internal sistem: format PAT-YYYYMMDD-NNNNN
            // Digunakan untuk pencarian dan referensi internal
            $table->string('patient_code', 30)->unique();

            // Nama tampilan — hanya data sintetis/dummy, bukan nama nyata
            $table->string('display_name', 100);

            // NIK tersamar: hanya digunakan untuk identifikasi antarmuka
            // Format: XXXX-****-XXXX (digit tengah disembunyikan)
            // Bukan NIK asli — ini identifier dummy yang di-mask
            $table->string('masked_nik', 30)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

