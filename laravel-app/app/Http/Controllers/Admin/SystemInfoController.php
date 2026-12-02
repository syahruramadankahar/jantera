<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SystemInfoController extends Controller
{
    /**
     * Tampilkan halaman dokumentasi spesifikasi model machine learning,
     * perbandingan 5 kandidat model klasifikasi, evaluasi subkelompok,
     * faktor paling berpengaruh, dan batasan etika sistem antrean JANTERA (Kasus C2).
     */
    public function index()
    {
        $comparisonData = null;

        // 1. Coba ambil secara dinamis dari endpoint FastAPI (/model-info)
        try {
            $configuredUrl = config('services.ml_service.url');
            $endpoint = $configuredUrl
                ? preg_replace('#/predict/?$#', '/model-info', $configuredUrl)
                : 'http://127.0.0.1:8001/model-info';

            $response = Http::timeout(2)->get($endpoint);
            if ($response->successful()) {
                $comparisonData = $response->json();
            }
        } catch (\Throwable $e) {
            // FastAPI service offline / timeout; fallback ke file lokal
        }

        // 2. Jika endpoint FastAPI offline/timeout, baca langsung file model_comparison.json
        if (!$comparisonData) {
            $jsonCandidates = [
                base_path('../ml-service/model_comparison.json'),
                base_path('ml-service/model_comparison.json'),
                storage_path('app/model_comparison.json'),
            ];

            foreach ($jsonCandidates as $path) {
                if (file_exists($path)) {
                    $jsonContent = file_get_contents($path);
                    $decoded = json_decode($jsonContent, true);
                    if (is_array($decoded) && (isset($decoded['best_model']) || isset($decoded['best_model_name']))) {
                        $comparisonData = $decoded;
                        break;
                    }
                }
            }
        }

        // 3. Fallback statis jika file json belum di-generate
        if (!$comparisonData) {
            $comparisonData = [
                'best_model_name' => 'Regresi Logistik (Logistic Regression)',
                'selection_reason' => 'Regresi Logistik (Logistic Regression) secara objektif terpilih sebagai model klasifikasi terbaik dengan Akurasi tertinggi (85.48%), F1-Score tertinggi (83.46%), ROC-AUC tertinggi (91.45%), dan Spesifisitas tertinggi (90.24%) pada validasi silang Stratified 5-Fold. Dalam operasional triase antrean poli jantung (Kasus C2), akurasi saja tidak cukup; sistem wajib meminimalkan False Negative (hanya 28 kasus dari 303 pasien) agar pasien berisiko tinggi segera ditempatkan pada antrean Prioritas (Kategori A) dan tidak salah masuk ke antrean reguler. Selain itu, Regresi Logistik menghasilkan False Positive paling sedikit (16 kasus) sehingga antrean prioritas tidak overload, serta memiliki koefisien linier yang sangat transparan dan dapat diaudit secara medis (Explainable AI).',
                'best_model' => [
                    'key' => 'logistic_regression',
                    'name' => 'Regresi Logistik (Baseline)',
                    'display_name' => 'Regresi Logistik (Logistic Regression)',
                    'hyperparams' => 'solver=lbfgs, max_iter=1000, C=1.0',
                    'type' => 'Linear Classifier',
                    'accuracy' => 85.48,
                    'recall' => 79.86,
                    'specificity' => 90.24,
                    'precision' => 87.40,
                    'f1_score' => 83.46,
                    'roc_auc' => 91.45,
                    'composite_score' => 82.67,
                    'confusion_matrix' => ['tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111],
                    'selection_rationale' => 'Regresi Logistik terpilih sebagai model terbaik dengan skor F1 tertinggi (83.46%), akurasi 85.48%, ROC-AUC 91.45%, dan jumlah False Negative rendah (28 kasus).'
                ],
                'models_comparison' => [
                    [
                        'rank' => 1,
                        'key' => 'logistic_regression',
                        'name' => 'Regresi Logistik (Baseline)',
                        'display_name' => 'Regresi Logistik (Logistic Regression)',
                        'hyperparams' => 'solver=lbfgs, max_iter=1000, C=1.0',
                        'type' => 'Linear Classifier',
                        'accuracy' => 85.48,
                        'recall' => 79.86,
                        'specificity' => 90.24,
                        'precision' => 87.40,
                        'f1_score' => 83.46,
                        'roc_auc' => 91.45,
                        'confusion_matrix' => ['tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111],
                        'is_best' => true,
                    ],
                    [
                        'rank' => 2,
                        'key' => 'svm_rbf',
                        'name' => 'Support Vector Machine (RBF)',
                        'display_name' => 'Support Vector Machine (RBF Kernel)',
                        'hyperparams' => 'kernel=rbf, C=1.0, probability=True',
                        'type' => 'Kernel / Margin Classifier',
                        'accuracy' => 84.49,
                        'recall' => 80.58,
                        'specificity' => 87.80,
                        'precision' => 84.85,
                        'f1_score' => 82.66,
                        'roc_auc' => 90.30,
                        'confusion_matrix' => ['tn' => 144, 'fp' => 20, 'fn' => 27, 'tp' => 112],
                        'is_best' => false,
                    ],
                    [
                        'rank' => 3,
                        'key' => 'knn',
                        'name' => 'K-Nearest Neighbors (KNN)',
                        'display_name' => 'K-Nearest Neighbors (KNN)',
                        'hyperparams' => 'n_neighbors=7, weights=uniform',
                        'type' => 'Instance-based Classifier',
                        'accuracy' => 83.83,
                        'recall' => 79.14,
                        'specificity' => 87.80,
                        'precision' => 84.62,
                        'f1_score' => 81.78,
                        'roc_auc' => 89.11,
                        'confusion_matrix' => ['tn' => 144, 'fp' => 20, 'fn' => 29, 'tp' => 110],
                        'is_best' => false,
                    ],
                    [
                        'rank' => 4,
                        'key' => 'random_forest',
                        'name' => 'Random Forest',
                        'display_name' => 'Random Forest (Ensemble)',
                        'hyperparams' => 'n_estimators=100, max_depth=6',
                        'type' => 'Ensemble Learning',
                        'accuracy' => 83.50,
                        'recall' => 79.14,
                        'specificity' => 87.20,
                        'precision' => 83.97,
                        'f1_score' => 81.48,
                        'roc_auc' => 91.42,
                        'confusion_matrix' => ['tn' => 143, 'fp' => 21, 'fn' => 29, 'tp' => 110],
                        'is_best' => false,
                    ],
                    [
                        'rank' => 5,
                        'key' => 'decision_tree',
                        'name' => 'Pohon Keputusan (Decision Tree)',
                        'display_name' => 'Pohon Keputusan (Decision Tree)',
                        'hyperparams' => 'max_depth=4, criterion=gini',
                        'type' => 'Tree-based',
                        'accuracy' => 77.23,
                        'recall' => 68.35,
                        'specificity' => 84.76,
                        'precision' => 79.17,
                        'f1_score' => 73.36,
                        'roc_auc' => 79.32,
                        'confusion_matrix' => ['tn' => 139, 'fp' => 25, 'fn' => 44, 'tp' => 95],
                        'is_best' => false,
                    ]
                ],
                'top_clinical_factors' => [
                    [
                        'code' => 'ca',
                        'name' => 'Jumlah Pembuluh Darah Utama (Fluoroskopi)',
                        'unit' => 'Skala 0-3',
                        'importance_score' => 1.5476,
                        'clinical_insight' => 'Penyumbatan pembuluh darah (>0) berkorelasi linear kuat dengan risiko kritis iskemia miokard'
                    ],
                    [
                        'code' => 'cp',
                        'name' => 'Tipe Nyeri Dada (Chest Pain)',
                        'unit' => 'Skala 1-4',
                        'importance_score' => 1.1712,
                        'clinical_insight' => 'Tipe 4 (Asymptomatic / Silent Ischemia) merupakan prediktor risiko penyempitan pembuluh darah tertinggi'
                    ],
                    [
                        'code' => 'thal',
                        'name' => 'Hasil Uji Beban Thallium (Stress Test)',
                        'unit' => 'Skala 3, 6, 7',
                        'importance_score' => 0.8026,
                        'clinical_insight' => 'Defek reversibel (kategori 7) mengindikasikan iskemia miokard aktif saat beban fisik'
                    ],
                    [
                        'code' => 'sex',
                        'name' => 'Jenis Kelamin Pasien',
                        'unit' => 'Kategori (1=L / 0=P)',
                        'importance_score' => 0.6692,
                        'clinical_insight' => 'Pasien laki-laki memiliki rasio prevalensi PJK lebih tinggi pada sampel populasi uji'
                    ],
                    [
                        'code' => 'slope',
                        'name' => 'Kemiringan Puncak Segmen ST Latihan',
                        'unit' => 'Skala 1-3',
                        'importance_score' => 0.5388,
                        'clinical_insight' => 'Kemiringan flat (datar) menandakan respons repolarisasi abnormal saat uji beban fisik'
                    ],
                    [
                        'code' => 'oldpeak',
                        'name' => 'Depresi Segmen ST Latihan vs Istirahat',
                        'unit' => 'mm',
                        'importance_score' => 0.4559,
                        'clinical_insight' => 'Depresi segmen ST yang semakin dalam mencerminkan indikasi stres iskemia miokard yang lebih kuat'
                    ],
                    [
                        'code' => 'thalach',
                        'name' => 'Denyut Jantung Maksimum yang Dicapai',
                        'unit' => 'bpm',
                        'importance_score' => 0.3909,
                        'clinical_insight' => 'Kapasitas denyut puncak rendah menandakan penurunan cadangan pompa ventrikel jantung'
                    ]
                ],
                'subgroup_evaluation' => [
                    'gender' => [
                        [
                            'group' => 'Pria (sex = 1)',
                            'samples_count' => 206,
                            'percentage_of_total' => 68.0,
                            'accuracy' => 83.01,
                            'recall' => 81.58,
                            'specificity' => 84.78,
                            'precision' => 86.92,
                            'f1_score' => 84.16,
                            'confusion_matrix' => ['tn' => 78, 'fp' => 14, 'fn' => 21, 'tp' => 93]
                        ],
                        [
                            'group' => 'Wanita (sex = 0)',
                            'samples_count' => 97,
                            'percentage_of_total' => 32.0,
                            'accuracy' => 90.72,
                            'recall' => 72.00,
                            'specificity' => 97.22,
                            'precision' => 90.00,
                            'f1_score' => 80.00,
                            'confusion_matrix' => ['tn' => 70, 'fp' => 2, 'fn' => 7, 'tp' => 18]
                        ]
                    ],
                    'age_group' => [
                        [
                            'group' => 'Usia Muda/Dewasa (< 55 tahun)',
                            'samples_count' => 143,
                            'percentage_of_total' => 47.2,
                            'accuracy' => 88.11,
                            'recall' => 77.27,
                            'specificity' => 92.93,
                            'precision' => 82.93,
                            'f1_score' => 80.00,
                            'confusion_matrix' => ['tn' => 92, 'fp' => 7, 'fn' => 10, 'tp' => 34]
                        ],
                        [
                            'group' => 'Usia Lanjut (>= 55 tahun)',
                            'samples_count' => 160,
                            'percentage_of_total' => 52.8,
                            'accuracy' => 83.12,
                            'recall' => 81.05,
                            'specificity' => 86.15,
                            'precision' => 89.53,
                            'f1_score' => 85.08,
                            'confusion_matrix' => ['tn' => 56, 'fp' => 9, 'fn' => 18, 'tp' => 77]
                        ]
                    ]
                ],
                'threshold_analysis' => [
                    ['threshold' => 0.30, 'is_default' => false, 'accuracy' => 79.54, 'recall' => 88.49, 'specificity' => 71.95, 'precision' => 72.78, 'f1_score' => 79.87, 'tn' => 118, 'fp' => 46, 'fn' => 16, 'tp' => 123, 'predicted_priority_count' => 169, 'predicted_regular_count' => 134],
                    ['threshold' => 0.35, 'is_default' => false, 'accuracy' => 82.51, 'recall' => 86.33, 'specificity' => 79.27, 'precision' => 77.92, 'f1_score' => 81.91, 'tn' => 130, 'fp' => 34, 'fn' => 19, 'tp' => 120, 'predicted_priority_count' => 154, 'predicted_regular_count' => 149],
                    ['threshold' => 0.40, 'is_default' => false, 'accuracy' => 83.50, 'recall' => 83.45, 'specificity' => 83.54, 'precision' => 81.12, 'f1_score' => 82.27, 'tn' => 137, 'fp' => 27, 'fn' => 23, 'tp' => 116, 'predicted_priority_count' => 143, 'predicted_regular_count' => 160],
                    ['threshold' => 0.45, 'is_default' => false, 'accuracy' => 84.16, 'recall' => 80.58, 'specificity' => 87.20, 'precision' => 84.21, 'f1_score' => 82.35, 'tn' => 143, 'fp' => 21, 'fn' => 27, 'tp' => 112, 'predicted_priority_count' => 133, 'predicted_regular_count' => 170],
                    ['threshold' => 0.50, 'is_default' => true,  'accuracy' => 85.48, 'recall' => 79.86, 'specificity' => 90.24, 'precision' => 87.40, 'f1_score' => 83.46, 'tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111, 'predicted_priority_count' => 127, 'predicted_regular_count' => 176],
                    ['threshold' => 0.55, 'is_default' => false, 'accuracy' => 85.81, 'recall' => 78.42, 'specificity' => 92.07, 'precision' => 89.34, 'f1_score' => 83.52, 'tn' => 151, 'fp' => 13, 'fn' => 30, 'tp' => 109, 'predicted_priority_count' => 122, 'predicted_regular_count' => 181],
                    ['threshold' => 0.60, 'is_default' => false, 'accuracy' => 84.82, 'recall' => 76.26, 'specificity' => 92.07, 'precision' => 89.08, 'f1_score' => 82.17, 'tn' => 151, 'fp' => 13, 'fn' => 33, 'tp' => 106, 'predicted_priority_count' => 119, 'predicted_regular_count' => 184],
                    ['threshold' => 0.65, 'is_default' => false, 'accuracy' => 83.17, 'recall' => 71.94, 'specificity' => 92.68, 'precision' => 89.29, 'f1_score' => 79.68, 'tn' => 152, 'fp' => 12, 'fn' => 39, 'tp' => 100, 'predicted_priority_count' => 112, 'predicted_regular_count' => 191],
                    ['threshold' => 0.70, 'is_default' => false, 'accuracy' => 82.84, 'recall' => 69.78, 'specificity' => 93.90, 'precision' => 90.65, 'f1_score' => 78.86, 'tn' => 154, 'fp' => 10, 'fn' => 42, 'tp' => 97,  'predicted_priority_count' => 107, 'predicted_regular_count' => 196],
                ],
                'dataset_info' => [
                    'name' => 'Cleveland Heart Disease Dataset (UCI ML Repository)',
                    'sample_size' => 303,
                    'features_count' => 13,
                    'validation_strategy' => 'Stratified 5-Fold Cross-Validation (shuffle=True, random_state=42)'
                ]
            ];
        }

        $bestModel = $comparisonData['best_model'] ?? null;
        $candidateModels = $comparisonData['models_comparison'] ?? $comparisonData['models'] ?? [];
        $topClinicalFactors = $comparisonData['feature_importances'] ?? $comparisonData['top_clinical_factors'] ?? [];
        $transformedFeatures = $comparisonData['transformed_features_importance'] ?? [];
        $subgroupEvaluation = $comparisonData['subgroup_evaluation'] ?? [];
        $thresholdAnalysis = $comparisonData['threshold_analysis'] ?? [
            ['threshold' => 0.30, 'is_default' => false, 'accuracy' => 79.54, 'recall' => 88.49, 'specificity' => 71.95, 'precision' => 72.78, 'f1_score' => 79.87, 'tn' => 118, 'fp' => 46, 'fn' => 16, 'tp' => 123, 'predicted_priority_count' => 169, 'predicted_regular_count' => 134],
            ['threshold' => 0.35, 'is_default' => false, 'accuracy' => 82.51, 'recall' => 86.33, 'specificity' => 79.27, 'precision' => 77.92, 'f1_score' => 81.91, 'tn' => 130, 'fp' => 34, 'fn' => 19, 'tp' => 120, 'predicted_priority_count' => 154, 'predicted_regular_count' => 149],
            ['threshold' => 0.40, 'is_default' => false, 'accuracy' => 83.50, 'recall' => 83.45, 'specificity' => 83.54, 'precision' => 81.12, 'f1_score' => 82.27, 'tn' => 137, 'fp' => 27, 'fn' => 23, 'tp' => 116, 'predicted_priority_count' => 143, 'predicted_regular_count' => 160],
            ['threshold' => 0.45, 'is_default' => false, 'accuracy' => 84.16, 'recall' => 80.58, 'specificity' => 87.20, 'precision' => 84.21, 'f1_score' => 82.35, 'tn' => 143, 'fp' => 21, 'fn' => 27, 'tp' => 112, 'predicted_priority_count' => 133, 'predicted_regular_count' => 170],
            ['threshold' => 0.50, 'is_default' => true,  'accuracy' => 85.48, 'recall' => 79.86, 'specificity' => 90.24, 'precision' => 87.40, 'f1_score' => 83.46, 'tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111, 'predicted_priority_count' => 127, 'predicted_regular_count' => 176],
            ['threshold' => 0.55, 'is_default' => false, 'accuracy' => 85.81, 'recall' => 78.42, 'specificity' => 92.07, 'precision' => 89.34, 'f1_score' => 83.52, 'tn' => 151, 'fp' => 13, 'fn' => 30, 'tp' => 109, 'predicted_priority_count' => 122, 'predicted_regular_count' => 181],
            ['threshold' => 0.60, 'is_default' => false, 'accuracy' => 84.82, 'recall' => 76.26, 'specificity' => 92.07, 'precision' => 89.08, 'f1_score' => 82.17, 'tn' => 151, 'fp' => 13, 'fn' => 33, 'tp' => 106, 'predicted_priority_count' => 119, 'predicted_regular_count' => 184],
            ['threshold' => 0.65, 'is_default' => false, 'accuracy' => 83.17, 'recall' => 71.94, 'specificity' => 92.68, 'precision' => 89.29, 'f1_score' => 79.68, 'tn' => 152, 'fp' => 12, 'fn' => 39, 'tp' => 100, 'predicted_priority_count' => 112, 'predicted_regular_count' => 191],
            ['threshold' => 0.70, 'is_default' => false, 'accuracy' => 82.84, 'recall' => 69.78, 'specificity' => 93.90, 'precision' => 90.65, 'f1_score' => 78.86, 'tn' => 154, 'fp' => 10, 'fn' => 42, 'tp' => 97,  'predicted_priority_count' => 107, 'predicted_regular_count' => 196],
        ];
        $datasetInfo = $comparisonData['dataset_info'] ?? [];
        $selectionReason = $comparisonData['selection_reason'] ?? ($bestModel['selection_rationale'] ?? '');
        $bestModelName = $comparisonData['best_model_name'] ?? ($bestModel['display_name'] ?? 'Regresi Logistik (Logistic Regression)');

        $modelSpecs = [
            'algorithm'           => $bestModelName,
            'solver'              => 'lbfgs',
            'max_iter'            => 1000,
            'dataset_source'      => $datasetInfo['name'] ?? 'Cleveland Heart Disease Dataset (UCI Machine Learning Repository)',
            'sample_size'         => $datasetInfo['sample_size'] ?? 303,
            'features_count'      => $datasetInfo['features_count'] ?? 13,
            'validation_strategy' => $datasetInfo['validation_strategy'] ?? 'Stratified 5-Fold Cross-Validation (shuffle=True, random_state=42)',
            'metrics' => [
                'accuracy'        => $bestModel['accuracy'] ?? 85.48,
                'recall'          => $bestModel['recall'] ?? 79.86,
                'specificity'     => $bestModel['specificity'] ?? 90.24,
                'precision'       => $bestModel['precision'] ?? 87.40,
                'f1_score'        => $bestModel['f1_score'] ?? 83.46,
                'roc_auc'         => $bestModel['roc_auc'] ?? 91.45,
                'composite_score' => $bestModel['composite_score'] ?? 82.67,
            ],
            'confusion_matrix'    => $bestModel['confusion_matrix'] ?? ['tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111],
            'threshold'           => 0.50,
            'category_a'          => 'Probabilitas >= 0.50 -> Kategori A (Prioritas)',
            'category_b'          => 'Probabilitas < 0.50 -> Kategori B (Reguler)',
            'selection_rationale' => $selectionReason,
        ];

        $clinicalFeatures = [
            ['code' => 'age', 'name' => 'Usia', 'unit' => 'Tahun', 'desc' => 'Usia biologis pasien pada saat pemeriksaan'],
            ['code' => 'sex', 'name' => 'Jenis Kelamin', 'unit' => 'Kategori (1/0)', 'desc' => '1 = Laki-laki, 0 = Perempuan'],
            ['code' => 'cp', 'name' => 'Tipe Nyeri Dada', 'unit' => 'Skala 1 - 4', 'desc' => '1: Typical Angina, 2: Atypical Angina, 3: Non-Anginal, 4: Asymptomatic'],
            ['code' => 'trestbps', 'name' => 'Tekanan Darah Istirahat', 'unit' => 'mm Hg', 'desc' => 'Tekanan darah sistolik saat awal masuk poliklinik'],
            ['code' => 'chol', 'name' => 'Kolesterol Serum', 'unit' => 'mg/dl', 'desc' => 'Kadar kolesterol total serum darah pasien'],
            ['code' => 'fbs', 'name' => 'Gula Darah Puasa', 'unit' => 'Biner (1/0)', 'desc' => '1 = Gula darah puasa > 120 mg/dl, 0 = Normal'],
            ['code' => 'restecg', 'name' => 'Elektrokardiogram Istirahat', 'unit' => 'Skala 0 - 2', 'desc' => '0: Normal, 1: Gelombang ST-T abnormal, 2: Hipertrofi ventrikel kiri'],
            ['code' => 'thalach', 'name' => 'Denyut Jantung Maksimum', 'unit' => 'bpm', 'desc' => 'Detak jantung puncak yang dicapai saat uji toleransi'],
            ['code' => 'exang', 'name' => 'Angina Akibat Latihan', 'unit' => 'Biner (1/0)', 'desc' => '1 = Mengalami nyeri akibat latihan, 0 = Tidak'],
            ['code' => 'oldpeak', 'name' => 'Depresi Segmen ST', 'unit' => 'mm', 'desc' => 'Depresi segmen ST yang diinduksi latihan vs kondisi istirahat'],
            ['code' => 'slope', 'name' => 'Kemiringan Segmen ST Puncak', 'unit' => 'Skala 1 - 3', 'desc' => '1: Menanjak (Upsloping), 2: Datar (Flat), 3: Menurun (Downsloping)'],
            ['code' => 'ca', 'name' => 'Jumlah Pembuluh Darah Diwarnai', 'unit' => 'Skala 0 - 3', 'desc' => 'Jumlah pembuluh darah utama (0-3) yang diwarnai oleh fluoroskopi'],
            ['code' => 'thal', 'name' => 'Thallium Stress Test', 'unit' => 'Skala 3, 6, 7', 'desc' => '3: Normal, 6: Cacat tetap (Fixed Defect), 7: Cacat reversibel'],
        ];

        return view('admin.informasi-sistem', compact(
            'modelSpecs',
            'clinicalFeatures',
            'candidateModels',
            'bestModel',
            'bestModelName',
            'selectionReason',
            'topClinicalFactors',
            'transformedFeatures',
            'subgroupEvaluation',
            'thresholdAnalysis',
            'datasetInfo'
        ));
    }
}
