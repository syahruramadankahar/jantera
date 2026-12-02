<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel pemeriksaan menyimpan 13 atribut klinis dari dataset
     * Cleveland Heart Disease (data publik, de-identifikasi).
     * Atribut ini digunakan sebagai input ke model prediktif (Regresi Logistik).
     *
     * PENTING:
     * - Ini BUKAN tabel diagnosis klinis.
     * - Kolom queue_category adalah output model, bukan tingkat keparahan penyakit.
     * - model_class dan model_probability adalah metadata model, bukan hasil medis.
     *
     * Mapping atribut klinis (Cleveland dataset):
     * - age       : usia dalam tahun
     * - sex       : 0 = perempuan, 1 = laki-laki
     * - cp        : tipe nyeri dada (0=typical angina, 1=atypical, 2=non-anginal, 3=asymptomatic)
     * - trestbps  : tekanan darah istirahat (mmHg)
     * - chol      : kolesterol serum (mg/dl)
     * - fbs       : gula darah puasa > 120 mg/dl (0=tidak, 1=ya)
     * - restecg   : hasil EKG istirahat (0=normal, 1=ST-T abnormal, 2=LVH probable)
     * - thalach   : denyut jantung maksimum yang dicapai
     * - exang     : angina akibat olahraga (0=tidak, 1=ya)
     * - oldpeak   : depresi ST akibat olahraga relatif terhadap istirahat
     * - slope     : kemiringan segmen ST puncak olahraga (0=upsloping, 1=flat, 2=downsloping)
     * - ca        : jumlah pembuluh utama yang berwarna di fluoroskopi (0–3)
     * - thal      : thalassemia (0=normal, 1=fixed defect, 2=reversible defect)
     */
    public function up(): void
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->id();

            // Referensi ke pasien — tidak hapus examination jika pasien dihapus (restrict)
            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->restrictOnDelete();

            // Referensi ke perawat yang memproses
            // Nullable: jika akun perawat dihapus, riwayat pemeriksaan tetap ada
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // ── 13 Atribut Klinis (input model) ────────────────────────────
            // Semua nullable agar form dapat disimpan draft sebelum divalidasi

            // Usia (0–120 tahun)
            $table->unsignedTinyInteger('age')->nullable();

            // Jenis kelamin: 0=perempuan, 1=laki-laki
            $table->tinyInteger('sex')->nullable();

            // Tipe nyeri dada: 0–3
            $table->tinyInteger('cp')->nullable();

            // Tekanan darah istirahat (mmHg)
            $table->unsignedSmallInteger('trestbps')->nullable();

            // Kolesterol serum (mg/dl)
            $table->unsignedSmallInteger('chol')->nullable();

            // Gula darah puasa > 120 mg/dl: 0=tidak, 1=ya
            $table->tinyInteger('fbs')->nullable();

            // Hasil EKG istirahat: 0–2
            $table->tinyInteger('restecg')->nullable();

            // Denyut jantung maksimum
            $table->unsignedSmallInteger('thalach')->nullable();

            // Angina akibat olahraga: 0=tidak, 1=ya
            $table->tinyInteger('exang')->nullable();

            // Depresi ST (nilai desimal, contoh: 0.00–6.20)
            $table->decimal('oldpeak', 4, 2)->nullable();

            // Kemiringan segmen ST: 0–2
            $table->tinyInteger('slope')->nullable();

            // Jumlah pembuluh utama: 0–3
            $table->tinyInteger('ca')->nullable();

            // Thalassemia: 0–3
            $table->tinyInteger('thal')->nullable();

            // ── Output Model ────────────────────────────────────────────────

            // Kelas output dari model (misalnya 0 atau 1 dari logistic regression)
            // Nullable: belum ada nilai sebelum model dijalankan
            $table->tinyInteger('model_class')->nullable();

            // Probabilitas confidence dari model (0.0000–1.0000)
            $table->decimal('model_probability', 5, 4)->nullable();

            // Kategori antrean hasil pemetaan dari output model
            // Contoh: 'A' atau 'B' — bukan diagnosis klinis
            $table->string('queue_category', 10)->nullable();

            // ── Status Pemrosesan ────────────────────────────────────────────
            // Nilai: draft | processing | completed | failed
            $table->string('processing_status', 30)->default('draft');

            // Timestamp saat model memberikan respons
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examinations');
    }
};

