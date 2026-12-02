<?php

namespace App\Services;

use App\Models\Examination;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PredictionApiService
{
    /**
     * URL default endpoint inferensi FastAPI.
     */
    const DEFAULT_API_URL = 'http://127.0.0.1:8001/predict';

    /**
     * Pesan kesalahan standar saat layanan FastAPI tidak tersedia.
     */
    const UNAVAILABLE_MESSAGE = 'Layanan model prediksi sedang tidak tersedia. Nomor antrean tidak diterbitkan, silakan coba lagi.';

    /**
     * Evaluasi data 13 atribut klinis pasien ke layanan Python FastAPI.
     * Tidak menggunakan fallback diam-diam agar integritas antrean tetap terjaga.
     *
     * @param array<string, mixed> $clinicalData 13 atribut klinis
     * @return array{probability: float, class: int, queue_category: string}
     *
     * @throws RuntimeException Ketika endpoint FastAPI tidak dapat dihubungi, timeout, atau gagal merespons valid.
     */
    public static function evaluatePatient(array $clinicalData): array
    {
        $url = config('services.ml_service.url')
            ?: env('PREDICTION_API_URL')
            ?: (env('ML_SERVICE_URL') ? rtrim(env('ML_SERVICE_URL'), '/') . '/predict' : self::DEFAULT_API_URL);

        $timeout = max(1, (int) config('services.ml_service.timeout', 5));

        // Pastikan 13 atribut klinis dipetakan dengan tipe data yang persis
        $payload = [
            'age'      => (int) ($clinicalData['age'] ?? 0),
            'sex'      => (int) ($clinicalData['sex'] ?? 0),
            'cp'       => (int) ($clinicalData['cp'] ?? 0),
            'trestbps' => (int) ($clinicalData['trestbps'] ?? 0),
            'chol'     => (int) ($clinicalData['chol'] ?? 0),
            'fbs'      => (int) ($clinicalData['fbs'] ?? 0),
            'restecg'  => (int) ($clinicalData['restecg'] ?? 0),
            'thalach'  => (int) ($clinicalData['thalach'] ?? 0),
            'exang'    => (int) ($clinicalData['exang'] ?? 0),
            'oldpeak'  => (float) ($clinicalData['oldpeak'] ?? 0.0),
            'slope'    => (int) ($clinicalData['slope'] ?? 0),
            'ca'       => (float) ($clinicalData['ca'] ?? 0.0),
            'thal'     => (int) ($clinicalData['thal'] ?? 0),
        ];

        try {
            $response = Http::timeout($timeout)->connectTimeout(2)->post($url, $payload);

            if (! $response->successful()) {
                Log::warning("Prediction API HTTP error: {$response->status()} - {$response->body()}");
                throw new RuntimeException(self::UNAVAILABLE_MESSAGE);
            }

            $data = $response->json();

            if (
                ! is_array($data)
                || ! isset($data['probability'], $data['class'], $data['queue_category'])
                || ! is_numeric($data['probability'])
            ) {
                Log::warning('Prediction API returned malformed JSON payload.');
                throw new RuntimeException(self::UNAVAILABLE_MESSAGE);
            }

            return [
                'probability'    => (float) $data['probability'],
                'class'          => (int) $data['class'],
                'queue_category' => (string) $data['queue_category'],
                'all_factors'    => is_array($data['all_factors'] ?? null) ? array_values($data['all_factors']) : [],
                'top_factors'    => is_array($data['top_factors'] ?? null) ? array_values($data['top_factors']) : [],
            ];
        } catch (RuntimeException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::warning("Prediction API connection failed ({$e->getMessage()}).");
            throw new RuntimeException(self::UNAVAILABLE_MESSAGE, 0, $e);
        }
    }

    /**
     * Backward compatibility wrapper untuk instance call.
     */
    public function predict(array $clinicalData): array
    {
        return self::evaluatePatient($clinicalData);
    }

    /**
     * Kembalikan kontribusi seluruh 13 atribut klinis untuk satu rekaman pemeriksaan.
     * Jika `factor_contributions` tersimpan dari FastAPI saat proses, gunakan langsung.
     * Untuk riwayat lama / data test tanpa payload tersimpan, hitung fallback deterministik
     * berbasis bobot Regresi Logistik pada model_comparison.json dan nilai aktual pasien.
     *
     * @return list<array{feature: string, label: string, patient_value: string, contribution: float, direction: string}>
     */
    public static function resolveFactorsForExamination(?Examination $examination): array
    {
        if ($examination && is_array($examination->factor_contributions) && count($examination->factor_contributions) === 13) {
            $normalized = array_map(function ($item) {
                $contrib = round((float) ($item['contribution'] ?? 0), 4);
                if (abs($contrib) < 1e-9) {
                    $contrib = 0.0;
                    $direction = 'netral';
                } else {
                    $direction = $item['direction'] ?? ($contrib > 0 ? 'prioritas' : 'reguler');
                }

                return [
                    'feature'       => (string) ($item['feature'] ?? ''),
                    'label'         => (string) ($item['label'] ?? ''),
                    'patient_value' => (string) ($item['patient_value'] ?? '-'),
                    'contribution'  => $contrib,
                    'direction'     => (string) $direction,
                ];
            }, $examination->factor_contributions);

            usort($normalized, fn (array $a, array $b) => abs($b['contribution']) <=> abs($a['contribution']));
            return $normalized;
        }

        return self::computeFallbackFactors($examination);
    }

    /**
     * Hitung fallback kontribusi 13 atribut dari koefisien model_comparison.json
     * agar riwayat lama atau record tanpa `factor_contributions` tetap tampil lengkap.
     *
     * @return list<array{feature: string, label: string, patient_value: string, contribution: float, direction: string}>
     */
    public static function computeFallbackFactors(?Examination $examination): array
    {
        $labels = [
            'age'      => 'Usia Pasien',
            'sex'      => 'Jenis Kelamin',
            'cp'       => 'Tipe Nyeri Dada',
            'trestbps' => 'Tekanan Darah Istirahat',
            'chol'     => 'Kadar Kolesterol Serum',
            'fbs'      => 'Gula Darah Puasa (> 120 mg/dL)',
            'restecg'  => 'Hasil EKG Istirahat',
            'thalach'  => 'Denyut Jantung Maksimum',
            'exang'    => 'Angina Akibat Aktivitas Fisik',
            'oldpeak'  => 'Depresi Segmen ST (Oldpeak)',
            'slope'    => 'Kemiringan Puncak Segmen ST',
            'ca'       => 'Jumlah Pembuluh Darah Utama',
            'thal'     => 'Hasil Uji Thallium',
        ];

        $numericScalers = [
            'age'      => ['mean' => 54.438944,  'scale' => 9.023735,  'default_coef' => -0.1444],
            'trestbps' => ['mean' => 131.689769, 'scale' => 17.570681, 'default_coef' => 0.3907],
            'chol'     => ['mean' => 246.693069, 'scale' => 51.691406, 'default_coef' => 0.1918],
            'thalach'  => ['mean' => 149.607261, 'scale' => 22.837225, 'default_coef' => -0.3909],
            'oldpeak'  => ['mean' => 1.039604,   'scale' => 1.159157,  'default_coef' => 0.4559],
        ];

        $subFeatureWeights = self::loadSubFeatureWeights();

        $clinical = $examination ? $examination->toClinicalArray() : [
            'age' => 54, 'sex' => 1, 'cp' => 1, 'trestbps' => 130, 'chol' => 240, 'fbs' => 0,
            'restecg' => 0, 'thalach' => 150, 'exang' => 0, 'oldpeak' => 1.0, 'slope' => 1, 'ca' => 0, 'thal' => 3,
        ];

        $factors = [];
        foreach ($labels as $feature => $label) {
            $rawValue = $clinical[$feature] ?? 0;

            if (isset($numericScalers[$feature])) {
                $scaler = $numericScalers[$feature];
                $coef = $subFeatureWeights["numerik__{$feature}"] ?? $scaler['default_coef'];
                $z = (((float) $rawValue) - $scaler['mean']) / $scaler['scale'];
                $rawContrib = $z * $coef;
            } else {
                $catVal = self::normalizeCategoryCode($feature, (int) round((float) $rawValue));
                $key = sprintf('kategorikal__%s_%.1f', $feature, (float) $catVal);
                $rawContrib = $subFeatureWeights[$key] ?? 0.0;
            }

            $contrib = round((float) $rawContrib, 4);
            if (abs($contrib) < 1e-9) {
                $contrib = 0.0;
                $direction = 'netral';
            } else {
                $direction = $contrib > 0 ? 'prioritas' : 'reguler';
            }

            $factors[] = [
                'feature'       => $feature,
                'label'         => $label,
                'patient_value' => self::formatPatientValue($feature, $rawValue),
                'contribution'  => $contrib,
                'direction'     => $direction,
            ];
        }

        usort($factors, fn (array $a, array $b) => abs($b['contribution']) <=> abs($a['contribution']));
        return $factors;
    }

    /**
     * Muat bobot fitur hasil pelatihan dari model_comparison.json jika tersedia.
     *
     * @return array<string, float>
     */
    protected static function loadSubFeatureWeights(): array
    {
        $defaults = [
            'numerik__age'              => -0.1444,
            'numerik__trestbps'         => 0.3907,
            'numerik__chol'             => 0.1918,
            'numerik__thalach'          => -0.3909,
            'numerik__oldpeak'          => 0.4559,
            'kategorikal__sex_0.0'      => -0.6692,
            'kategorikal__sex_1.0'      => 0.6635,
            'kategorikal__cp_1.0'       => -0.7005,
            'kategorikal__cp_2.0'       => 0.1232,
            'kategorikal__cp_3.0'       => -0.5997,
            'kategorikal__cp_4.0'       => 1.1712,
            'kategorikal__fbs_0.0'      => 0.1382,
            'kategorikal__fbs_1.0'      => -0.1439,
            'kategorikal__restecg_0.0'  => -0.2563,
            'kategorikal__restecg_1.0'  => 0.0814,
            'kategorikal__restecg_2.0'  => 0.1692,
            'kategorikal__exang_0.0'    => -0.3440,
            'kategorikal__exang_1.0'    => 0.3383,
            'kategorikal__slope_1.0'    => -0.4777,
            'kategorikal__slope_2.0'    => 0.5388,
            'kategorikal__slope_3.0'    => -0.0668,
            'kategorikal__ca_0.0'       => -1.5476,
            'kategorikal__ca_1.0'       => 0.3498,
            'kategorikal__ca_2.0'       => 0.9211,
            'kategorikal__ca_3.0'       => 0.2711,
            'kategorikal__thal_3.0'     => -0.4566,
            'kategorikal__thal_6.0'     => -0.3518,
            'kategorikal__thal_7.0'     => 0.8026,
        ];

        $path = base_path('../ml-service/model_comparison.json');
        if (! file_exists($path)) {
            return $defaults;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded) || ! is_array($decoded['feature_importances'] ?? null)) {
            return $defaults;
        }

        foreach ($decoded['feature_importances'] as $item) {
            foreach ($item['sub_features'] ?? [] as $sub) {
                if (isset($sub['name'], $sub['weight'])) {
                    $defaults[(string) $sub['name']] = (float) $sub['weight'];
                }
            }
        }

        return $defaults;
    }

    /**
     * Normalisasi kode kategori input agar selaras dengan kategori OneHotEncoder Cleveland.
     */
    protected static function normalizeCategoryCode(string $feature, int $val): int
    {
        if ($feature === 'cp' && $val === 0) {
            return 1;
        }
        if ($feature === 'slope' && $val === 0) {
            return 1;
        }
        if ($feature === 'thal') {
            return match ($val) {
                2       => 3,
                1       => 6,
                default => $val,
            };
        }

        return $val;
    }

    /**
     * Format nilai atribut pasien dalam Bahasa Indonesia yang mudah dipahami.
     */
    protected static function formatPatientValue(string $feature, mixed $value): string
    {
        $intVal = (int) round((float) $value);

        return match ($feature) {
            'age'      => "{$intVal} tahun",
            'sex'      => $intVal === 1 ? 'Laki-laki' : 'Perempuan',
            'cp'       => match ($intVal) {
                0, 1    => 'Angina Tipikal',
                2       => 'Angina Atipikal',
                3       => 'Nyeri Non-Anginal',
                4       => 'Asimtomatik',
                default => "Tipe {$intVal}",
            },
            'trestbps' => "{$intVal} mmHg",
            'chol'     => "{$intVal} mg/dL",
            'fbs'      => $intVal === 1 ? '> 120 mg/dL (Ya)' : '≤ 120 mg/dL (Tidak)',
            'restecg'  => match ($intVal) {
                0       => 'Normal',
                1       => 'Abnormalitas Gelombang ST-T',
                2       => 'Hipertrofi Ventrikel Kiri',
                default => "Kategori {$intVal}",
            },
            'thalach'  => "{$intVal} bpm",
            'exang'    => $intVal === 1 ? 'Ya (Ada Angina)' : 'Tidak',
            'oldpeak'  => number_format((float) $value, 1, '.', '') . ' mm',
            'slope'    => match ($intVal) {
                0, 1    => 'Naik (Upsloping)',
                2       => 'Datar (Flat)',
                3       => 'Menurun (Downsloping)',
                default => "Tipe {$intVal}",
            },
            'ca'       => "{$intVal} pembuluh",
            'thal'     => match ($intVal) {
                2, 3    => 'Normal',
                1, 6    => 'Defek Tetap (Fixed)',
                7       => 'Defek Reversibel',
                default => "Skala {$intVal}",
            },
            default    => (string) $value,
        };
    }
}
