<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom role dan is_active ke tabel users yang sudah ada.
     * Kolom ini diperlukan untuk membedakan akses Admin dan Perawat
     * serta mengontrol status aktif akun tanpa menghapus data riwayat.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role: 'admin' atau 'perawat'
            $table->string('role', 20)->default('perawat')->after('password');

            // Status aktif akun — jika false, login ditolak
            // Tidak menghapus akun sehingga riwayat tetap terjaga
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};

