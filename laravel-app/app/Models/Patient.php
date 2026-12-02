<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * Catatan: Seluruh data adalah sintetis/de-identifikasi.
     * 13 atribut klinis tersimpan langsung di tabel patients
     * sebagai master Rekam Medis Elektronik (RME) terpusat.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_code',
        'display_name',
        'masked_nik',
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
    ];

    /**
     * Atribut yang otomatis di-cast.
     */
    protected $casts = [
        'age'      => 'integer',
        'sex'      => 'integer',
        'cp'       => 'integer',
        'trestbps' => 'integer',
        'chol'     => 'integer',
        'fbs'      => 'integer',
        'restecg'  => 'integer',
        'thalach'  => 'integer',
        'exang'    => 'integer',
        'oldpeak'  => 'float',
        'slope'    => 'integer',
        'ca'       => 'integer',
        'thal'     => 'integer',
    ];

    /**
     * Accessor yang disematkan ke JSON array.
     */
    protected $appends = [
        'clinical_profile',
    ];

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Semua riwayat pemeriksaan / kunjungan yang terkait dengan pasien ini.
     */
    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class);
    }

    // ── Helper & Accessor Rekam Medis Klinis ──────────────────────────────────

    /**
     * Pastikan NIK selalu dikembalikan sebagai 16 digit angka utuh tanpa karakter masking (* atau -).
     */
    public function getMaskedNikAttribute($value): string
    {
        if (empty($value)) {
            return sprintf('737101180565%04d', $this->id ?? 1);
        }
        $digits = preg_replace('/[^0-9]/', '', (string)$value);
        if (strlen($digits) === 16) {
            return $digits;
        }
        if (strlen($digits) > 0 && strlen($digits) < 16) {
            return str_pad($digits, 16, '0', STR_PAD_RIGHT);
        }
        if (strlen($digits) > 16) {
            return substr($digits, 0, 16);
        }
        return sprintf('737101180565%04d', $this->id ?? 1);
    }

    /**
     * Simpan NIK selalu dalam bentuk 16 digit angka bersih tanpa tanda bintang atau strip.
     */
    public function setMaskedNikAttribute($value): void
    {
        $digits = preg_replace('/[^0-9]/', '', (string)$value);
        if (strlen($digits) === 16) {
            $this->attributes['masked_nik'] = $digits;
        } elseif (strlen($digits) > 0) {
            $this->attributes['masked_nik'] = str_pad(substr($digits, 0, 16), 16, '0', STR_PAD_RIGHT);
        } else {
            $this->attributes['masked_nik'] = sprintf('737101180565%04d', rand(1, 9999));
        }
    }

    /**
     * Dapatkan profil 13 atribut klinis RME lengkap dengan label deskriptif.
     */
    public function getClinicalProfileAttribute(): array
    {
        $age = $this->age ?? 50;
        $sex = $this->sex ?? 1;
        $cp = $this->cp ?? 1;
        $trestbps = $this->trestbps ?? 120;
        $chol = $this->chol ?? 200;
        $fbs = $this->fbs ?? 0;
        $restecg = $this->restecg ?? 0;
        $thalach = $this->thalach ?? 150;
        $exang = $this->exang ?? 0;
        $oldpeak = number_format((float) ($this->oldpeak ?? 1.0), 1, '.', '');
        $slope = $this->slope ?? 1;
        $ca = (int) ($this->ca ?? 0);
        $thal = $this->thal ?? 3;

        $cpLabels = [
            0 => '0 (Typical angina)',
            1 => '1 (Typical angina)',
            2 => '2 (Atypical angina)',
            3 => '3 (Non-anginal pain)',
            4 => '4 (Asymptomatic)',
        ];

        $restecgLabels = [
            0 => '0 (Normal)',
            1 => '1 (ST-T wave abn.)',
            2 => '2 (LVH probable)',
        ];

        $slopeLabels = [
            0 => '0 (Upsloping)',
            1 => '1 (Upsloping)',
            2 => '2 (Flat)',
            3 => '3 (Downsloping)',
        ];

        $thalLabels = [
            1 => '1 (Fixed defect)',
            2 => '2 (Normal)',
            3 => '3 (Normal)',
            6 => '6 (Fixed defect)',
            7 => '7 (Reversible defect)',
        ];

        return [
            'age'            => $age,
            'sex'            => $sex,
            'sex_label'      => $sex == 1 ? 'Laki-laki' : 'Perempuan',
            'cp'             => $cp,
            'cp_label'       => $cpLabels[$cp] ?? "Tipe {$cp}",
            'trestbps'       => $trestbps,
            'chol'           => $chol,
            'fbs'            => $fbs,
            'fbs_label'      => $fbs == 1 ? '1 (> 120 mg/dL)' : '0 (< 120 mg/dL)',
            'restecg'        => $restecg,
            'restecg_label'  => $restecgLabels[$restecg] ?? "RestECG {$restecg}",
            'thalach'        => $thalach,
            'exang'          => $exang,
            'exang_label'    => $exang == 1 ? '1 (Ya)' : '0 (Tidak)',
            'oldpeak'        => $oldpeak,
            'slope'          => $slope,
            'slope_label'    => $slopeLabels[$slope] ?? "Slope {$slope}",
            'ca'             => $ca,
            'ca_label'       => "{$ca} pembuluh terwarnai",
            'thal'           => $thal,
            'thal_label'     => $thalLabels[$thal] ?? "Thal {$thal}",
        ];
    }
}
