<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel antrean menyimpan nomor antrean yang di-generate sistem
     * setelah model memberikan kategori antrean.
     *
     * Status yang diizinkan (sesuai scope sistem):
     * - draft                   : antrean dibuat namun belum dikonfirmasi
     * - processing              : sedang mengirim data ke layanan model
     * - generated               : nomor antrean berhasil dibuat
     * - failed                  : pemrosesan model gagal
     * - cancelled_before_processing : dibatalkan sebelum diproses
     *
     * Status yang TIDAK diizinkan (di luar scope):
     * - called, in_examination, examination_completed, waiting_for_doctor, dll.
     */
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();

            // Referensi ke pemeriksaan — satu pemeriksaan memiliki satu antrean
            // Jika pemeriksaan dihapus, antrean juga dihapus (cascade logis)
            // Namun karena riwayat penting, gunakan restrict
            $table->foreignId('examination_id')
                  ->unique()  // relasi hasOne dari Examination
                  ->constrained('examinations')
                  ->restrictOnDelete();

            // Nomor antrean: format "A-001", "B-001", dll.
            $table->string('queue_number', 20);

            // Kategori antrean hasil dari model: 'A' atau 'B'
            // Disalin dari examinations.queue_category untuk kemudahan akses
            $table->string('queue_category', 10);

            // Status antrean — hanya nilai yang diizinkan sesuai scope
            $table->string('status', 40)->default('draft');

            // Timestamp saat nomor antrean berhasil di-generate
            $table->timestamp('generated_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};

