<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Examination extends Model
{
    /** @use HasFactory<\Database\Factories\ExaminationFactory> */
    use HasFactory;

    /**
     * Status pemrosesan yang diizinkan.
     */
    const STATUS_DRAFT      = 'draft';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED  = 'completed';
    const STATUS_FAILED     = 'failed';

    /**
     * The attributes that are mass assignable.
     *
     * Catatan: 13 atribut klinis adalah input fitur untuk model prediktif,
     * bukan data klinis diagnostik. Nilai berasal dari dataset Cleveland
     * Heart Disease yang merupakan data publik de-identifikasi.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'user_id',
        // 13 atribut klinis (input model)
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
        // Output model
        'model_class',
        'model_probability',
        'queue_category',
        'factor_contributions',
        // Status
        'processing_status',
        'processed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age'               => 'integer',
            'sex'               => 'integer',
            'cp'                => 'integer',
            'trestbps'          => 'integer',
            'chol'              => 'integer',
            'fbs'               => 'integer',
            'restecg'           => 'integer',
            'thalach'           => 'integer',
            'exang'             => 'integer',
            'oldpeak'           => 'decimal:2',
            'slope'             => 'integer',
            'ca'                => 'integer',
            'thal'              => 'integer',
            'model_class'          => 'integer',
            'model_probability'    => 'decimal:4',
            'factor_contributions' => 'array',
            'processed_at'         => 'datetime',
        ];
    }

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Pasien yang terkait dengan pemeriksaan ini.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Perawat yang memproses pemeriksaan ini.
     * Nullable karena akun perawat bisa dinonaktifkan/dihapus.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Antrean yang dihasilkan dari pemeriksaan ini.
     * Relasi hasOne — satu pemeriksaan menghasilkan satu antrean.
     */
    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }

    // ── Helper Methods ────────────────────────────────────────────────────────

    /**
     * Kumpulkan 13 atribut klinis sebagai array untuk dikirim ke layanan model.
     *
     * @return array<string, mixed>
     */
    public function toClinicalArray(): array
    {
        return [
            'age'      => $this->age,
            'sex'      => $this->sex,
            'cp'       => $this->cp,
            'trestbps' => $this->trestbps,
            'chol'     => $this->chol,
            'fbs'      => $this->fbs,
            'restecg'  => $this->restecg,
            'thalach'  => $this->thalach,
            'exang'    => $this->exang,
            'oldpeak'  => $this->oldpeak,
            'slope'    => $this->slope,
            'ca'       => $this->ca,
            'thal'     => $this->thal,
        ];
    }

    /**
     * Cek apakah semua 13 atribut klinis telah terisi.
     */
    public function isClinicalDataComplete(): bool
    {
        $fields = ['age', 'sex', 'cp', 'trestbps', 'chol', 'fbs',
                   'restecg', 'thalach', 'exang', 'oldpeak', 'slope', 'ca', 'thal'];

        foreach ($fields as $field) {
            if (is_null($this->{$field})) {
                return false;
            }
        }

        return true;
    }
}

