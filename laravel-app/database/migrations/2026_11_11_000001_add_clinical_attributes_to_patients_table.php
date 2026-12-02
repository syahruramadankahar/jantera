<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan 13 atribut klinis langsung ke tabel master patients
     * sebagai representasi Rekam Medis Elektronik (RME) terpusat (SATUSEHAT).
     */
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->unsignedTinyInteger('age')->nullable()->after('masked_nik');
            $table->tinyInteger('sex')->nullable()->after('age');
            $table->tinyInteger('cp')->nullable()->after('sex');
            $table->unsignedSmallInteger('trestbps')->nullable()->after('cp');
            $table->unsignedSmallInteger('chol')->nullable()->after('trestbps');
            $table->tinyInteger('fbs')->nullable()->after('chol');
            $table->tinyInteger('restecg')->nullable()->after('fbs');
            $table->unsignedSmallInteger('thalach')->nullable()->after('restecg');
            $table->tinyInteger('exang')->nullable()->after('thalach');
            $table->decimal('oldpeak', 4, 2)->nullable()->after('exang');
            $table->tinyInteger('slope')->nullable()->after('oldpeak');
            $table->tinyInteger('ca')->nullable()->after('slope');
            $table->tinyInteger('thal')->nullable()->after('ca');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'age',
                'sex',
                'cp',
                'trestbps',
                'chol',
                'fbs',
                'restecg',
                'thalach',
                'exang',
                'oldpeak',
                'slope',
                'ca',
                'thal',
            ]);
        });
    }
};

