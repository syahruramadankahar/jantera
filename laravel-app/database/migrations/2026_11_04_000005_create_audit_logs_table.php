<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel audit log untuk mencatat aktivitas penting dalam sistem:
     * - login / logout
     * - pembuatan akun perawat
     * - perubahan status akun
     * - pencarian / pemilihan pasien
     * - pemrosesan antrean
     * - pembuatan nomor antrean
     * - kegagalan pemrosesan
     *
     * user_id nullable untuk log sistem (bukan dari pengguna tertentu).
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Pengguna yang melakukan aksi — nullable untuk log sistem/otomatis
            // Jika akun dihapus, log tetap ada (nullOnDelete)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Jenis aksi yang dicatat
            // Contoh: 'login', 'logout', 'create_nurse', 'process_queue',
            //         'generate_queue_number', 'processing_failed',
            //         'search_patient', 'select_patient', 'deactivate_nurse'
            $table->string('action', 60);

            // Tipe entitas yang terlibat (opsional)
            // Contoh: 'User', 'Patient', 'Examination', 'Queue'
            $table->string('entity_type', 60)->nullable();

            // ID entitas yang terlibat (opsional)
            $table->unsignedBigInteger('entity_id')->nullable();

            // Detail tambahan dalam format JSON
            // Contoh: IP address, user agent, perubahan data, pesan error
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};

