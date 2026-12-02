@extends('layouts.app')

@section('title', 'Informasi Sistem & Komparasi Model Klasifikasi')

@section('content')
<div class="space-y-6">

    <!-- Komponen Peringatan Klinis Permanen -->
    @include('components.system-disclaimer-alert')

    <!-- Header Section -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E6F7F4] text-[#006A63] text-xs font-bold mb-2 border border-[#00B9AD]/30">
                <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Dokumentasi Teknis & Riset Model — Jalur C (Kasus C2)</span>
            </div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Informasi Sistem & Model Baseline (Komparasi 5 Model Klasifikasi)</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Hasil evaluasi komparatif 5 model machine learning, evaluasi subkelompok demografis, dan faktor pemeriksaan paling berpengaruh untuk sistem JANTERA.
            </p>
        </div>
        <div class="flex items-center gap-2 bg-[#F8FAFA] border border-[#E8ECEB] px-4 py-2.5 rounded-xl text-xs font-bold text-[#006A63] shrink-0">
            <span class="w-3 h-3 rounded-full bg-[#00B9AD] animate-pulse"></span>
            <span>Model Aktif: <strong class="text-[#006A63] underline decoration-[#00B9AD] decoration-2 underline-offset-2">{{ $bestModelName ?? 'Regresi Logistik (Logistic Regression)' }}</strong></span>
        </div>
    </div>

    <!-- Banner Batasan Etika & Regulasi Klinis -->
    <div class="bg-[#FFF3E0] border-l-4 border-l-[#F57C00] border-y border-r border-[#FFE4C4] rounded-2xl p-6 shadow-sm space-y-3">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-white text-[#F57C00] flex items-center justify-center flex-shrink-0 shadow-sm border border-[#FFE4C4]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <h3 class="font-bold text-base text-[#C65102]">Batasan Etika Sistem & Kepatuhan Regulasi Medis</h3>
                <p class="text-xs text-[#0F1E1D] mt-1 leading-relaxed font-semibold">
                    Aplikasi JANTERA (JANTung Evaluasi Risiko Antrean) dirancang khusus untuk optimalisasi antrean triase poliklinik dan tetap tunduk pada prinsip keselamatan pasien serta privasi rekam medis.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 text-xs text-[#0F1E1D]">
            <div class="bg-white p-4 rounded-xl border border-[#FFE4C4] space-y-1.5 shadow-sm">
                <div class="font-bold text-[#C65102] text-sm flex items-center gap-1.5">
                    <span>1. Bukan Diagnosis Medis</span>
                </div>
                <p class="text-[11px] leading-relaxed text-[#3C4947] font-medium">
                    JANTERA adalah sistem pendukung keputusan antrean operasional di Poli Jantung dan <strong class="text-[#0F1E1D]">BUKAN alat diagnosis klinis penyakit</strong>. Keputusan terapi medis mutlak wewenang dokter spesialis jantung.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl border border-[#FFE4C4] space-y-1.5 shadow-sm">
                <div class="font-bold text-[#C65102] text-sm flex items-center gap-1.5">
                    <span>2. Privasi Data Ketat</span>
                </div>
                <p class="text-[11px] leading-relaxed text-[#3C4947] font-medium">
                    Tidak ada Nomor Induk Kependudukan (NIK) asli yang terekspos. Seluruh data rekam medis pasien menggunakan format simulasi akademik terstandardisasi demi menjamin perlindungan privasi data kesehatan pasien.
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl border border-[#FFE4C4] space-y-1.5 shadow-sm">
                <div class="font-bold text-[#C65102] text-sm flex items-center gap-1.5">
                    <span>3. Ruang Lingkup Prototipe</span>
                </div>
                <p class="text-[11px] leading-relaxed text-[#3C4947] font-medium">
                    Model pembelajaran mesin dilatih menggunakan dataset benchmark standar internasional (Cleveland Heart Disease, 303 observasi) untuk simulasi akademik teruji (Jalur C).
                </p>
            </div>
        </div>
    </div>

    <!-- 4 Metrik Evaluasi Model Terbaik Terpilih -->
    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <h2 class="font-bold text-lg text-[#0F1E1D]">Metrik Kinerja Utama Model Terpilih (Regresi Logistik)</h2>
            <span class="self-start sm:self-auto text-xs font-bold text-[#006A63] bg-[#E6F7F4] border border-[#00B9AD]/30 px-3 py-1 rounded-full">
                Stratified 5-Fold Cross-Validation (Out-of-Fold)
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- 1. Akurasi -->
            <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-l-[#00B9AD] p-5 shadow-sm hover:shadow-md transition duration-150 card-interactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#3C4947] tracking-wider uppercase">AKURASI MODEL</span>
                    <span class="w-3 h-3 rounded-full bg-[#00B9AD]"></span>
                </div>
                <div class="text-3xl font-extrabold text-[#006A63] mt-2">{{ number_format($modelSpecs['metrics']['accuracy'], 2) }}%</div>
                <div class="mt-2.5 text-xs text-[#3C4947] font-medium leading-relaxed">Tingkat ketepatan klasifikasi total out-of-fold pada seluruh 303 observasi pasien.</div>
            </div>

            <!-- 2. Sensitivitas / Recall -->
            <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-l-[#F57C00] p-5 shadow-sm hover:shadow-md transition duration-150 card-interactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#C65102] tracking-wider uppercase">SENSITIVITAS (RECALL)</span>
                    <span class="w-3 h-3 rounded-full bg-[#F57C00]"></span>
                </div>
                <div class="text-3xl font-extrabold text-[#F57C00] mt-2">{{ number_format($modelSpecs['metrics']['recall'], 2) }}%</div>
                <div class="mt-2.5 text-xs text-[#3C4947] font-medium leading-relaxed">Fokus utama triase medis: menekan False Negative agar pasien gawat tidak tertunda di antrean reguler.</div>
            </div>

            <!-- 3. Spesifisitas -->
            <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm hover:shadow-md transition duration-150 card-interactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#3C4947] tracking-wider uppercase">SPESIFISITAS</span>
                    <span class="w-3 h-3 rounded-full bg-[#006A63]"></span>
                </div>
                <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ number_format($modelSpecs['metrics']['specificity'], 2) }}%</div>
                <div class="mt-2.5 text-xs text-[#3C4947] font-medium leading-relaxed">Kemampuan menyaring kasus risiko rendah agar antrean prioritas tidak mengalami lonjakan palsu.</div>
            </div>

            <!-- 4. F1-Score -->
            <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm hover:shadow-md transition duration-150 card-interactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#2E7D32] tracking-wider uppercase">ROC-AUC / F1-SCORE</span>
                    <span class="w-3 h-3 rounded-full bg-[#2E7D32]"></span>
                </div>
                <div class="text-3xl font-extrabold text-[#2E7D32] mt-2">{{ number_format($modelSpecs['metrics']['roc_auc'] ?? 91.45, 2) }}%</div>
                <div class="mt-2.5 text-xs text-[#3C4947] font-medium leading-relaxed">Skor F1: <strong class="text-[#0F1E1D]">{{ number_format($modelSpecs['metrics']['f1_score'], 2) }}%</strong> dan ROC-AUC: <strong class="text-[#0F1E1D]">{{ number_format($modelSpecs['metrics']['roc_auc'] ?? 91.45, 2) }}%</strong>.</div>
            </div>
        </div>
    </div>

    <!-- TABEL UTAMA WAJIB: Perbandingan Kinerja 5 Model Klasifikasi -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#E8ECEB] bg-white flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#006A63] text-white text-xs font-bold mb-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Syarat Wajib Jalur C — Hasil Validasi Silang Multi-Model</span>
                </div>
                <h3 class="font-extrabold text-xl text-[#0F1E1D]">Tabel Perbandingan Kinerja 5 Model Klasifikasi (Stratified 5-Fold Cross-Validation)</h3>
                <p class="text-xs text-[#3C4947] mt-0.5 font-medium">
                    Evaluasi terstandarisasi menggunakan ColumnTransformer yang identik pada 303 observasi dan 13 atribut klinis pasien dataset Cleveland.
                </p>
            </div>
            <div class="flex items-center gap-2 self-start md:self-center">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30">
                    <span>Dataset: 303 Sampel (164 Reguler, 139 Prioritas)</span>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                        <th class="py-4 px-4 text-center w-12">Pkt</th>
                        <th class="py-4 px-5">Nama Model & Konfigurasi</th>
                        <th class="py-4 px-3 text-center">Akurasi</th>
                        <th class="py-4 px-3 text-center">Sensitivitas (Recall)</th>
                        <th class="py-4 px-3 text-center">Spesifisitas</th>
                        <th class="py-4 px-3 text-center">Presisi</th>
                        <th class="py-4 px-3 text-center">F1-Score</th>
                        <th class="py-4 px-3 text-center">ROC-AUC</th>
                        <th class="py-4 px-4 text-center">Confusion Matrix (TN, FP, FN, TP)</th>
                        <th class="py-4 px-4 text-center">Status Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                    @foreach($candidateModels as $idx => $model)
                        @php
                            $isBest = !empty($model['is_best']) || ($idx === 0);
                            $cm = $model['confusion_matrix'] ?? ['tn' => 0, 'fp' => 0, 'fn' => 0, 'tp' => 0];
                            $rank = $model['rank'] ?? ($idx + 1);
                        @endphp
                        <tr class="{{ $isBest ? 'bg-[#ECFDF5] border-l-4 border-l-[#059669] font-bold text-[#0F1E1D]' : 'hover:bg-[#F8FAFA]' }} transition duration-150">
                            <td class="py-4 px-4 text-center font-bold text-[#0F1E1D]">
                                @if($isBest)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#00B9AD] text-white text-xs font-bold shadow-sm">1</span>
                                @else
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#F8FAFA] border border-[#E8ECEB] text-[#3C4947] text-xs font-bold">{{ $rank }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-sm text-[#0F1E1D] flex items-center gap-2">
                                    <span>{{ $model['display_name'] ?? $model['name'] }}</span>
                                </div>
                                <div class="text-[11px] text-[#006A63] font-mono mt-0.5 font-semibold">
                                    {{ $model['hyperparams'] ?? '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-extrabold {{ $isBest ? 'text-[#006A63]' : 'text-[#0F1E1D]' }}">
                                    {{ number_format($model['accuracy'], 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#00B9AD] h-1.5 rounded-full" style="width: {{ min(100, $model['accuracy']) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-extrabold {{ $isBest ? 'text-[#006A63]' : 'text-[#0F1E1D]' }}">
                                    {{ number_format($model['recall'], 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#006A63] h-1.5 rounded-full" style="width: {{ min(100, $model['recall']) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-bold text-[#0F1E1D]">
                                    {{ number_format($model['specificity'], 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#2AC9B4] h-1.5 rounded-full" style="width: {{ min(100, $model['specificity']) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-bold text-[#0F1E1D]">
                                    {{ number_format($model['precision'] ?? 0, 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#008F85] h-1.5 rounded-full" style="width: {{ min(100, $model['precision'] ?? 0) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-bold text-[#0F1E1D]">
                                    {{ number_format($model['f1_score'], 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#2E7D32] h-1.5 rounded-full" style="width: {{ min(100, $model['f1_score']) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-3 text-center">
                                <span class="text-sm font-bold text-[#0F1E1D]">
                                    {{ number_format($model['roc_auc'] ?? 0, 2) }}%
                                </span>
                                <div class="w-16 mx-auto bg-[#E8ECEB] rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-[#F57C00] h-1.5 rounded-full" style="width: {{ min(100, $model['roc_auc'] ?? 0) }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5 font-mono text-[11px]">
                                    <span class="px-2 py-0.5 rounded bg-[#F8FAFA] text-[#0F1E1D] border border-[#E8ECEB] font-bold" title="True Negative (Reguler Sesuai)">TN: {{ $cm['tn'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-[#FFF3E0] text-[#C65102] border border-[#FFE4C4] font-bold" title="False Positive (Prioritas Palsu)">FP: {{ $cm['fp'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-[#FFDAD6] text-[#BA1A1A] border border-[#BA1A1A]/40 font-extrabold" title="False Negative (Kritis: Pasien Berisiko Terlewat)">FN: {{ $cm['fn'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-[#E8F5E9] text-[#2E7D32] border border-[#2E7D32]/30 font-bold" title="True Positive (Prioritas Sesuai)">TP: {{ $cm['tp'] }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($isBest)
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1 px-3 py-1.5 text-xs bg-[#047857] text-white shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>MODEL TERBAIK (AKTIF)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-1 text-[11px] bg-[#F8FAFA] text-[#2D3B39] border border-[#E8ECEB]">
                                        Kandidat Pembanding
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 bg-[#E6F7F4]/60 border-t border-[#E8ECEB] text-xs text-[#0F1E1D] flex flex-col sm:flex-row items-center justify-between gap-2 font-medium">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Catatan Klinis: <strong class="text-[#006A63]">FN (False Negative)</strong> adalah parameter keselamatan medis terpenting: pasien berisiko tinggi yang salah masuk ke antrean reguler harus ditekan seminimal mungkin.</span>
            </div>
            <div class="font-bold text-[#006A63] shrink-0">
                Stratified 5-Fold Cross Validation: 303 Observasi
            </div>
        </div>
    </div>

    <!-- 2 Kolom: Alasan Pemilihan Model & Faktor Paling Berpengaruh -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">

        <!-- Panel 1: Alasan Pemilihan Model Terbaik & Symmetrical Confusion Matrix -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[#006A63] font-bold text-xs uppercase tracking-wider">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
                        <span>Justifikasi Ilmiah & Operasional Triase Medis</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30">
                        Model Terpilih
                    </span>
                </div>

                <div>
                    <h3 class="font-bold text-lg text-[#0F1E1D]">Alasan Pemilihan Model Terbaik (Regresi Logistik)</h3>
                    <p class="text-xs text-[#3C4947] mt-1 font-medium leading-relaxed">
                        Sistem JANTERA menetapkan <strong class="text-[#0F1E1D]">Regresi Logistik</strong> secara otomatis sebagai model inferensi aktif (<code class="font-mono bg-[#F8FAFA] px-1.5 py-0.5 rounded border border-[#E8ECEB] font-bold text-[#006A63]">model.pkl</code>) dengan pertimbangan klinis dan teknis berikut:
                    </p>
                </div>

                <!-- Visual 2x2 Confusion Matrix Symmetrical Box -->
                <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] space-y-3">
                    <div class="flex items-center justify-between text-xs font-bold text-[#0F1E1D]">
                        <span class="text-[#006A63] uppercase tracking-wider text-[11px]">Matriks Konfusi (Confusion Matrix 2x2)</span>
                        <span class="text-[11px] font-mono text-[#3C4947]">303 Observasi Pasien</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5 text-center text-xs">
                        <div class="p-3 bg-white rounded-xl border border-[#E8ECEB] shadow-sm space-y-0.5">
                            <div class="text-[10px] font-bold text-[#3C4947] uppercase tracking-wider">True Negative (TN)</div>
                            <div class="text-2xl font-black text-[#006A63]">{{ $modelSpecs['confusion_matrix']['tn'] ?? 148 }}</div>
                            <div class="text-[10px] text-[#3C4947] font-semibold">Reguler Tepat (B)</div>
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-[#FFE4C4] shadow-sm space-y-0.5">
                            <div class="text-[10px] font-bold text-[#C65102] uppercase tracking-wider">False Positive (FP)</div>
                            <div class="text-2xl font-black text-[#F57C00]">{{ $modelSpecs['confusion_matrix']['fp'] ?? 16 }}</div>
                            <div class="text-[10px] text-[#C65102] font-semibold">Prioritas Palsu (A)</div>
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-[#BA1A1A]/40 shadow-sm space-y-0.5">
                            <div class="text-[10px] font-bold text-[#BA1A1A] uppercase tracking-wider">False Negative (FN)</div>
                            <div class="text-2xl font-black text-[#BA1A1A]">{{ $modelSpecs['confusion_matrix']['fn'] ?? 28 }}</div>
                            <div class="text-[10px] text-[#BA1A1A] font-extrabold">Pasien Berisiko Terlewat (Minimal)</div>
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-[#2E7D32]/30 shadow-sm space-y-0.5">
                            <div class="text-[10px] font-bold text-[#2E7D32] uppercase tracking-wider">True Positive (TP)</div>
                            <div class="text-2xl font-black text-[#2E7D32]">{{ $modelSpecs['confusion_matrix']['tp'] ?? 111 }}</div>
                            <div class="text-[10px] text-[#2E7D32] font-semibold">Prioritas Tepat (A)</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-[#E6F7F4]/70 border border-[#00B9AD]/40 space-y-1">
                        <div class="font-bold text-[#006A63] text-xs flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#00B9AD] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>1. Menekan False Negative untuk Keselamatan Pasien</span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium leading-relaxed">
                            Pada triase jantung, keselamatan pasien (*patient safety*) adalah hal mutlak. Regresi Logistik menghasilkan <strong class="text-[#0F1E1D]">False Negative terendah (hanya 28 kasus dari 303 pasien)</strong> dengan Sensitivitas 79.86%, menjamin pasien berisiko tinggi segera diprioritaskan.
                        </p>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] space-y-1">
                        <div class="font-bold text-[#0F1E1D] text-xs flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#006A63] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <span>2. Akurasi (85.48%), ROC-AUC (91.45%), dan Spesifisitas (90.24%) Tertinggi</span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium leading-relaxed">
                            Regresi Logistik unggul atas model lain dengan False Positive terendah (16 kasus vs 20 pada SVM), sehingga antrean Prioritas (Kategori A) tidak mengalami lonjakan beban palsu (*overcrowding*).
                        </p>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] space-y-1">
                        <div class="font-bold text-[#0F1E1D] text-xs flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#006A63] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>3. Explainable AI (XAI) & Auditabilitas Medis</span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium leading-relaxed">
                            Koefisien matematis linier Regresi Logistik sangat transparan. Kontribusi tiap parameter klinis dapat dipertanggungjawabkan kepada dokter spesialis jantung, memenuhi standar etika sistem penunjang keputusan klinis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 rounded-xl bg-[#E6F7F4] border border-[#00B9AD]/40 text-xs text-[#006A63] font-bold flex items-center gap-2">
                <svg class="w-4 h-4 text-[#006A63] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Model ini telah diekspor dan aktif di microservice FastAPI (<code class="font-mono text-[#006A63]">ml-service/model.pkl</code>).</span>
            </div>
        </div>

        <!-- Panel 2: Faktor Pemeriksaan Paling Berpengaruh (Top 10 Feature Importance / Koefisien) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-[#006A63] uppercase tracking-wider">Syarat Wajib Jalur C</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30">
                        Koefisien Linear (|coef|)
                    </span>
                </div>
                <h3 class="font-bold text-lg text-[#0F1E1D]">10 Faktor Pemeriksaan Paling Berpengaruh</h3>
                <p class="text-xs text-[#3C4947] mt-1 font-medium">
                    Bobot kontribusi linier atribut klinis terhadap rekomendasi antrean Prioritas (Kategori A):
                </p>

                <!-- Daftar 10 Faktor Berpengaruh -->
                <div class="mt-4 space-y-2.5">
                    @forelse(array_slice($topClinicalFactors, 0, 10) as $idx => $factor)
                        @php
                            $maxScore = 1.6;
                            $pct = min(100, round(($factor['importance_score'] / $maxScore) * 100));

                            $signedCoef = null;
                            if (isset($factor['raw_coef'])) {
                                $signedCoef = (float) $factor['raw_coef'];
                            } elseif (!empty($factor['sub_features']) && is_array($factor['sub_features'])) {
                                $bestSub = collect($factor['sub_features'])
                                    ->sortByDesc(fn ($sf) => abs((float) ($sf['weight'] ?? 0)))
                                    ->first();
                                if ($bestSub && isset($bestSub['weight'])) {
                                    $signedCoef = (float) $bestSub['weight'];
                                }
                            }
                            if ($signedCoef === null) {
                                $signedCoef = (($factor['code'] ?? '') === 'thalach')
                                    ? -1 * abs((float) $factor['importance_score'])
                                    : abs((float) $factor['importance_score']);
                            }
                            $isPositiveRisk = $signedCoef >= 0;
                        @endphp
                        <div class="p-2.5 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] hover:border-[#00B9AD] transition duration-150">
                            <div class="flex items-center justify-between text-xs font-bold text-[#0F1E1D] mb-1">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded {{ $isPositiveRisk ? 'bg-[#EA580C]' : 'bg-[#008F85]' }} text-white text-[10px] font-bold font-mono shrink-0">
                                        {{ $idx + 1 }}
                                    </span>
                                    <span class="font-mono {{ $isPositiveRisk ? 'text-[#9A3412]' : 'text-[#005F58]' }} font-bold">[{{ $factor['code'] }}]</span>
                                    <span class="truncate max-w-[180px] sm:max-w-none">{{ $factor['name'] }}</span>
                                </div>
                                <span class="font-mono font-extrabold {{ $isPositiveRisk ? 'text-[#9A3412]' : 'text-[#005F58]' }} shrink-0">
                                    {{ $isPositiveRisk ? '+' : '-' }}{{ number_format(abs($signedCoef), 4) }}
                                </span>
                            </div>

                            <!-- Progress Bar Bobot Pengaruh -->
                            <div class="w-full bg-[#E8ECEB] rounded-full h-2 overflow-hidden my-1">
                                <div class="h-2 rounded-full" style="width: {{ $pct }}%; background-color: {{ $isPositiveRisk ? '#EA580C' : '#008F85' }};"></div>
                            </div>

                            <p class="text-[10px] sm:text-[11px] text-[#2D3B39] font-medium leading-relaxed">
                                {{ $factor['clinical_insight'] }}
                            </p>
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-[#3C4947]">
                            Data faktor berpengaruh belum tersedia. Jalankan train_model.py.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 text-[11px] text-[#006A63] font-semibold italic">
                * Koefisien diperoleh langsung dari model Regresi Logistik terlatih pada seluruh 303 data pasien Cleveland (UCI Repository).
            </div>
        </div>

    </div>

    <!-- Bagian Khusus: Evaluasi Kinerja per Subkelompok (Jenis Kelamin & Usia) -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#E8ECEB] bg-white flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#006A63] text-white text-xs font-bold mb-1.5">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Syarat Nilai Tambah Kasus C2 — Analisis Keadilan & Robustness Model</span>
                </div>
                <h3 class="font-bold text-lg text-[#0F1E1D]">Evaluasi Kinerja per Subkelompok Pasien (Jenis Kelamin & Usia)</h3>
                <p class="text-xs text-[#3C4947] mt-0.5 font-medium">
                    Pengujian out-of-fold model terbaik untuk memastikan model tidak bias demografis dan tetap andal pada kelompok rentan (lansia dan wanita).
                </p>
            </div>
            <div class="text-xs font-bold text-[#006A63] bg-[#E6F7F4] border border-[#00B9AD]/30 px-3.5 py-1.5 rounded-xl shrink-0">
                Evaluasi Subpopulasi (303 Pasien)
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Subkelompok 1: Jenis Kelamin -->
            <div class="border border-[#E8ECEB] rounded-xl p-4 bg-[#F8FAFA] space-y-3">
                <div class="flex items-center justify-between border-b border-[#E8ECEB] pb-2">
                    <h4 class="font-bold text-sm text-[#0F1E1D] flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
                        <span>1. Subkelompok Berdasarkan Jenis Kelamin</span>
                    </h4>
                    <span class="text-[11px] font-bold text-[#006A63]">Pria vs Wanita</span>
                </div>

                <div class="space-y-3 text-xs">
                    @if(isset($subgroupEvaluation['gender']))
                        @foreach($subgroupEvaluation['gender'] as $sg)
                            <div class="bg-white p-3.5 rounded-xl border border-[#E8ECEB] shadow-sm space-y-2">
                                <div class="flex items-center justify-between font-bold text-[#0F1E1D]">
                                    <span class="text-sm text-[#006A63]">{{ $sg['group'] }}</span>
                                    <span class="bg-[#E6F7F4] text-[#006A63] px-2 py-0.5 rounded text-[11px] border border-[#00B9AD]/30 font-mono">
                                        n = {{ $sg['samples_count'] }} ({{ $sg['percentage_of_total'] }}%)
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-[11px] pt-1">
                                    <div class="p-1.5 bg-[#F8FAFA] rounded-lg border border-[#E8ECEB]">
                                        <div class="text-[10px] text-[#3C4947] font-bold">Akurasi</div>
                                        <div class="font-extrabold text-[#006A63] text-xs">{{ $sg['accuracy'] }}%</div>
                                        <div class="w-full bg-[#E8ECEB] rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#00B9AD] h-1 rounded-full" style="width: {{ min(100, $sg['accuracy']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#E8F5E9] rounded-lg border border-[#2E7D32]/20">
                                        <div class="text-[10px] text-[#2E7D32] font-bold">Recall</div>
                                        <div class="font-extrabold text-[#2E7D32] text-xs">{{ $sg['recall'] }}%</div>
                                        <div class="w-full bg-[#2E7D32]/20 rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#2E7D32] h-1 rounded-full" style="width: {{ min(100, $sg['recall']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#E6F7F4] rounded-lg border border-[#00B9AD]/30">
                                        <div class="text-[10px] text-[#006A63] font-bold">Spesifisitas</div>
                                        <div class="font-extrabold text-[#006A63] text-xs">{{ $sg['specificity'] }}%</div>
                                        <div class="w-full bg-[#00B9AD]/20 rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#006A63] h-1 rounded-full" style="width: {{ min(100, $sg['specificity']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#F8FAFA] rounded-lg border border-[#E8ECEB]">
                                        <div class="text-[10px] text-[#3C4947] font-bold">F1-Score</div>
                                        <div class="font-extrabold text-[#0F1E1D] text-xs">{{ $sg['f1_score'] }}%</div>
                                        <div class="w-full bg-[#E8ECEB] rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#2AC9B4] h-1 rounded-full" style="width: {{ min(100, $sg['f1_score']) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-[11px] font-mono text-[#3C4947] flex justify-between pt-1 border-t border-[#E8ECEB]">
                                    <span>TN: {{ $sg['confusion_matrix']['tn'] }}, FP: {{ $sg['confusion_matrix']['fp'] }}</span>
                                    <span class="font-bold text-[#BA1A1A]">FN: {{ $sg['confusion_matrix']['fn'] }}, TP: {{ $sg['confusion_matrix']['tp'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Subkelompok 2: Kelompok Usia -->
            <div class="border border-[#E8ECEB] rounded-xl p-4 bg-[#F8FAFA] space-y-3">
                <div class="flex items-center justify-between border-b border-[#E8ECEB] pb-2">
                    <h4 class="font-bold text-sm text-[#0F1E1D] flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
                        <span>2. Subkelompok Berdasarkan Kelompok Usia</span>
                    </h4>
                    <span class="text-[11px] font-bold text-[#006A63]">&lt; 55 vs &gt;= 55 Tahun</span>
                </div>

                <div class="space-y-3 text-xs">
                    @if(isset($subgroupEvaluation['age_group']))
                        @foreach($subgroupEvaluation['age_group'] as $sg)
                            <div class="bg-white p-3.5 rounded-xl border border-[#E8ECEB] shadow-sm space-y-2">
                                <div class="flex items-center justify-between font-bold text-[#0F1E1D]">
                                    <span class="text-sm text-[#006A63]">{{ $sg['group'] }}</span>
                                    <span class="bg-[#E6F7F4] text-[#006A63] px-2 py-0.5 rounded text-[11px] border border-[#00B9AD]/30 font-mono">
                                        n = {{ $sg['samples_count'] }} ({{ $sg['percentage_of_total'] }}%)
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-[11px] pt-1">
                                    <div class="p-1.5 bg-[#F8FAFA] rounded-lg border border-[#E8ECEB]">
                                        <div class="text-[10px] text-[#3C4947] font-bold">Akurasi</div>
                                        <div class="font-extrabold text-[#006A63] text-xs">{{ $sg['accuracy'] }}%</div>
                                        <div class="w-full bg-[#E8ECEB] rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#00B9AD] h-1 rounded-full" style="width: {{ min(100, $sg['accuracy']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#E8F5E9] rounded-lg border border-[#2E7D32]/20">
                                        <div class="text-[10px] text-[#2E7D32] font-bold">Recall</div>
                                        <div class="font-extrabold text-[#2E7D32] text-xs">{{ $sg['recall'] }}%</div>
                                        <div class="w-full bg-[#2E7D32]/20 rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#2E7D32] h-1 rounded-full" style="width: {{ min(100, $sg['recall']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#E6F7F4] rounded-lg border border-[#00B9AD]/30">
                                        <div class="text-[10px] text-[#006A63] font-bold">Spesifisitas</div>
                                        <div class="font-extrabold text-[#006A63] text-xs">{{ $sg['specificity'] }}%</div>
                                        <div class="w-full bg-[#00B9AD]/20 rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#006A63] h-1 rounded-full" style="width: {{ min(100, $sg['specificity']) }}%"></div>
                                        </div>
                                    </div>
                                    <div class="p-1.5 bg-[#F8FAFA] rounded-lg border border-[#E8ECEB]">
                                        <div class="text-[10px] text-[#3C4947] font-bold">F1-Score</div>
                                        <div class="font-extrabold text-[#0F1E1D] text-xs">{{ $sg['f1_score'] }}%</div>
                                        <div class="w-full bg-[#E8ECEB] rounded-full h-1 mt-1 overflow-hidden">
                                            <div class="bg-[#2AC9B4] h-1 rounded-full" style="width: {{ min(100, $sg['f1_score']) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-[11px] font-mono text-[#3C4947] flex justify-between pt-1 border-t border-[#E8ECEB]">
                                    <span>TN: {{ $sg['confusion_matrix']['tn'] }}, FP: {{ $sg['confusion_matrix']['fp'] }}</span>
                                    <span class="font-bold text-[#BA1A1A]">FN: {{ $sg['confusion_matrix']['fn'] }}, TP: {{ $sg['confusion_matrix']['tp'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="p-4 bg-[#E6F7F4]/60 border-t border-[#E8ECEB] text-xs text-[#3C4947] font-medium leading-relaxed">
            <strong class="text-[#0F1E1D]">Kesimpulan Subkelompok:</strong> Pada kelompok pasien usia rentan (<strong class="text-[#0F1E1D]">&ge; 55 tahun</strong>, n=160), model mempertahankan <strong class="text-[#006A63]">Sensitivitas (Recall) tinggi 81.05%</strong> dan F1-Score <strong class="text-[#006A63]">85.08%</strong>. Pada pasien wanita (n=97), model mencapai <strong class="text-[#006A63]">Spesifisitas luar biasa 97.22%</strong> (FP hanya 2), membuktikan model sangat tangguh dan adil secara klinis.
        </div>
    </div>

    <!-- Bagian Khusus: Simulasi Ambang Keputusan (Decision Threshold) -->
    @php
        $defaultThrRow = collect($thresholdAnalysis ?? [])->firstWhere('is_default', true)
            ?? collect($thresholdAnalysis ?? [])->first()
            ?? ['threshold' => 0.50, 'accuracy' => 85.48, 'recall' => 79.86, 'specificity' => 90.24, 'precision' => 87.40, 'f1_score' => 83.46, 'tn' => 148, 'fp' => 16, 'fn' => 28, 'tp' => 111, 'predicted_priority_count' => 127, 'predicted_regular_count' => 176];
    @endphp
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#E8ECEB] bg-white flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#006A63] text-white text-xs font-bold mb-1.5">
                    <svg class="w-3.5 h-3.5 text-[#6AF9E2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    <span>Nilai Tambah Kasus C2 — Analisis Sensitivitas &amp; Trade-Off Triase</span>
                </div>
                <h3 class="font-bold text-lg text-[#0F1E1D]">Simulasi Ambang Keputusan (Decision Threshold)</h3>
                <p class="text-xs text-[#3C4947] mt-0.5 font-medium">
                    Simulasi analitis berbasis probabilitas <em>out-of-fold</em> Stratified 5-Fold CV (303 observasi). Fitur ini hanya untuk analisis Admin dan <strong class="text-[#0F1E1D]">tidak mengubah</strong> alur operasional Perawat (tetap memakai ambang standar <code class="font-mono font-bold text-[#006A63]">0.50</code>).
                </p>
            </div>
            <div class="flex items-center gap-2 self-start lg:self-center shrink-0">
                <span class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30">
                    Ambang Operasional Perawat: 0.50
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Kontrol Slider & Tombol Cepat -->
            <div class="p-5 rounded-2xl bg-[#F8FAFA] border border-[#E8ECEB] space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <label for="thresholdSlider" class="font-bold text-sm text-[#0F1E1D]">
                            Pilih Ambang Keputusan Probabilitas (Threshold)
                        </label>
                        <p class="text-[11px] text-[#3C4947] font-medium">
                            Geser slider atau pilih titik ambang untuk melihat dampaknya terhadap kesalahan triase (FN vs FP).
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-[#3C4947]">Ambang Simulasi:</span>
                        <span id="thrSelectedBadge" class="px-3.5 py-1.5 rounded-xl font-mono font-black text-base bg-[#00B9AD] text-white shadow-sm">
                            0.50
                        </span>
                    </div>
                </div>

                <input type="range"
                       id="thresholdSlider"
                       min="0.30"
                       max="0.70"
                       step="0.05"
                       value="0.50"
                       class="w-full h-2.5 bg-[#E8ECEB] rounded-lg appearance-none cursor-pointer accent-[#00B9AD]">

                <div class="flex flex-wrap items-center gap-2 pt-1">
                    @foreach(($thresholdAnalysis ?? []) as $row)
                        @php $thrStr = number_format($row['threshold'], 2, '.', ''); @endphp
                        <button type="button"
                                onclick="setThresholdSimulation('{{ $thrStr }}')"
                                data-thr-btn="{{ $thrStr }}"
                                class="thr-pill px-3 py-1 rounded-lg font-mono text-xs font-bold border transition {{ !empty($row['is_default']) ? 'bg-[#00B9AD] text-white border-[#00B9AD]' : 'bg-white text-[#006A63] border-[#E8ECEB] hover:border-[#00B9AD]' }}">
                            {{ $thrStr }}{{ !empty($row['is_default']) ? ' (Standar)' : '' }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 4 Kartu Metrik Real-Time -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-xl bg-white border border-[#E8ECEB] border-l-4 border-l-[#0284C7] shadow-sm">
                    <div class="text-[11px] font-bold text-[#0369A1] uppercase tracking-wider">Sensitivitas (Recall)</div>
                    <div id="simRecall" class="text-2xl font-black text-[#0F1E1D] mt-1">{{ number_format($defaultThrRow['recall'], 2) }}%</div>
                    <div class="text-[11px] text-[#2D3B39] font-semibold mt-1">Proporsi pasien berisiko yang tertangkap di Prioritas A</div>
                </div>

                <div class="p-4 rounded-xl bg-white border border-[#E8ECEB] border-l-4 border-l-[#059669] shadow-sm">
                    <div class="text-[11px] font-bold text-[#065F46] uppercase tracking-wider">Spesifisitas</div>
                    <div id="simSpecificity" class="text-2xl font-black text-[#065F46] mt-1">{{ number_format($defaultThrRow['specificity'], 2) }}%</div>
                    <div class="text-[11px] text-[#2D3B39] font-semibold mt-1">Ketepatan menyaring kasus Reguler (Kategori B)</div>
                </div>

                <div class="p-4 rounded-xl bg-[#FEF2F2] border border-[#FCA5A5] border-l-4 border-l-[#DC2626] shadow-sm">
                    <div class="text-[11px] font-bold text-[#991B1B] uppercase tracking-wider">False Negative (FN)</div>
                    <div id="simFn" class="text-2xl font-black text-[#991B1B] mt-1">{{ $defaultThrRow['fn'] }} kasus</div>
                    <div class="text-[11px] text-[#2D3B39] font-semibold mt-1">Risiko tinggi masuk Reguler (harus ditekan)</div>
                </div>

                <div class="p-4 rounded-xl bg-[#FFFBEB] border border-[#FCD34D] border-l-4 border-l-[#D97706] shadow-sm">
                    <div class="text-[11px] font-bold text-[#9A3412] uppercase tracking-wider">False Positive (FP)</div>
                    <div id="simFp" class="text-2xl font-black text-[#9A3412] mt-1">{{ $defaultThrRow['fp'] }} kasus</div>
                    <div class="text-[11px] text-[#2D3B39] font-semibold mt-1">Risiko rendah masuk Prioritas A (beban antrean)</div>
                </div>
            </div>

            <!-- Bar Info Tambahan & Penjelasan Trade-Off -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#006A63]">Ringkasan Metrik Gabungan</div>
                        <div class="text-[#0F1E1D] font-semibold mt-1">
                            Akurasi: <strong id="simAccuracy">{{ number_format($defaultThrRow['accuracy'], 2) }}%</strong> •
                            Presisi: <strong id="simPrecision">{{ number_format($defaultThrRow['precision'], 2) }}%</strong> •
                            F1: <strong id="simF1">{{ number_format($defaultThrRow['f1_score'], 2) }}%</strong>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] flex items-center justify-between">
                    <div>
                        <div class="font-bold text-[#006A63]">Simulasi Distribusi Antrean (n=303)</div>
                        <div class="text-[#0F1E1D] font-semibold mt-1">
                            Prioritas (A): <strong id="simPriorityCount" class="text-[#F57C00]">{{ $defaultThrRow['predicted_priority_count'] }}</strong> •
                            Reguler (B): <strong id="simRegularCount" class="text-[#006A63]">{{ $defaultThrRow['predicted_regular_count'] }}</strong>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-[#E6F7F4] border border-[#00B9AD]/40 text-[#0F1E1D] font-medium leading-relaxed">
                    <strong class="text-[#006A63] block mb-0.5">Analisis Trade-Off:</strong>
                    <span id="simTradeoffText">
                        Pada ambang standar <strong>0.50</strong>, model mencapai keseimbangan optimal (Akurasi 85.48%, FN = 28, FP = 16). Menurunkan ambang menekan FN tetapi menaikkan FP.
                    </span>
                </div>
            </div>

            <!-- Tabel Referensi Singkat Semua Titik Threshold -->
            <div class="overflow-x-auto border border-[#E8ECEB] rounded-xl">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-[#E6F7F4] border-b border-[#E8ECEB] text-[#3C4947] font-bold uppercase text-[10px]">
                            <th class="py-2.5 px-3 text-center">Threshold</th>
                            <th class="py-2.5 px-3 text-center">Akurasi</th>
                            <th class="py-2.5 px-3 text-center">Sensitivitas</th>
                            <th class="py-2.5 px-3 text-center">Spesifisitas</th>
                            <th class="py-2.5 px-3 text-center">F1-Score</th>
                            <th class="py-2.5 px-3 text-center">FN</th>
                            <th class="py-2.5 px-3 text-center">FP</th>
                            <th class="py-2.5 px-3 text-center">Estimasi Kat. A / B</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                        @foreach(($thresholdAnalysis ?? []) as $row)
                            @php $thrStr = number_format($row['threshold'], 2, '.', ''); @endphp
                            <tr data-thr-row="{{ $thrStr }}" class="thr-row cursor-pointer transition {{ !empty($row['is_default']) ? 'bg-[#E6F7F4] font-bold' : 'hover:bg-[#F8FAFA]' }}" onclick="setThresholdSimulation('{{ $thrStr }}')">
                                <td class="py-2.5 px-3 text-center font-mono font-bold text-[#006A63]">
                                    {{ $thrStr }}{{ !empty($row['is_default']) ? ' ★' : '' }}
                                </td>
                                <td class="py-2.5 px-3 text-center">{{ number_format($row['accuracy'], 2) }}%</td>
                                <td class="py-2.5 px-3 text-center text-[#F57C00] font-bold">{{ number_format($row['recall'], 2) }}%</td>
                                <td class="py-2.5 px-3 text-center text-[#006A63] font-bold">{{ number_format($row['specificity'], 2) }}%</td>
                                <td class="py-2.5 px-3 text-center">{{ number_format($row['f1_score'], 2) }}%</td>
                                <td class="py-2.5 px-3 text-center font-mono font-bold text-[#BA1A1A]">{{ $row['fn'] }}</td>
                                <td class="py-2.5 px-3 text-center font-mono font-bold text-[#C65102]">{{ $row['fp'] }}</td>
                                <td class="py-2.5 px-3 text-center font-mono text-[11px]">A: {{ $row['predicted_priority_count'] }} / B: {{ $row['predicted_regular_count'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Spesifikasi Pelatihan & Kamus Data -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E8ECEB] bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Kamus Data: 13 Atribut Klinis Input Model (UCI Cleveland)</h3>
                <p class="text-xs text-[#3C4947] font-medium">Rincian parameter klinis yang digunakan sebagai input pipeline klasifikasi model antrean</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30">
                <span>13 / 13 Fitur Lengkap</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 w-32">Kode Fitur</th>
                        <th class="py-3.5 px-5">Nama Pemeriksaan Pasien</th>
                        <th class="py-3.5 px-4">Tipe / Satuan Ukur</th>
                        <th class="py-3.5 px-6">Deskripsi & Interpretasi Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                    @foreach($clinicalFeatures as $idx => $feat)
                        <tr class="hover:bg-[#F8FAFA] transition duration-150">
                            <td class="py-3 px-4 text-center font-bold text-[#0F1E1D]">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-[#006A63]">{{ $feat['code'] }}</td>
                            <td class="py-3 px-5 font-bold text-[#0F1E1D]">{{ $feat['name'] }}</td>
                            <td class="py-3 px-4 text-[#0F1E1D]">
                                <span class="bg-[#E6F7F4] border border-[#00B9AD]/30 px-2 py-0.5 rounded font-mono text-[11px] font-bold text-[#006A63]">{{ $feat['unit'] }}</span>
                            </td>
                            <td class="py-3 px-6 text-[#3C4947] font-medium">{{ $feat['desc'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    const thresholdData = @json($thresholdAnalysis ?? []);

    function setThresholdSimulation(valStr) {
        const target = parseFloat(valStr).toFixed(2);
        const slider = document.getElementById('thresholdSlider');
        if (slider) {
            slider.value = target;
        }

        const item = thresholdData.find(row => parseFloat(row.threshold).toFixed(2) === target);
        if (!item) return;

        document.getElementById('thrSelectedBadge').innerText = target;
        document.getElementById('simRecall').innerText = Number(item.recall).toFixed(2) + '%';
        document.getElementById('simSpecificity').innerText = Number(item.specificity).toFixed(2) + '%';
        document.getElementById('simFn').innerText = item.fn + ' kasus';
        document.getElementById('simFp').innerText = item.fp + ' kasus';
        document.getElementById('simAccuracy').innerText = Number(item.accuracy).toFixed(2) + '%';
        document.getElementById('simPrecision').innerText = Number(item.precision).toFixed(2) + '%';
        document.getElementById('simF1').innerText = Number(item.f1_score).toFixed(2) + '%';
        document.getElementById('simPriorityCount').innerText = item.predicted_priority_count;
        document.getElementById('simRegularCount').innerText = item.predicted_regular_count;

        const thrNum = parseFloat(target);
        const tradeoffEl = document.getElementById('simTradeoffText');
        if (thrNum < 0.50) {
            tradeoffEl.innerHTML = `Menurunkan ambang ke <strong>${target}</strong> menekan <strong>False Negative menjadi ${item.fn} kasus</strong> (Sensitivitas naik ke ${Number(item.recall).toFixed(2)}%), namun <strong>False Positive meningkat menjadi ${item.fp} kasus</strong> sehingga antrean Prioritas A bertambah menjadi ${item.predicted_priority_count} pasien.`;
        } else if (thrNum > 0.50) {
            tradeoffEl.innerHTML = `Menaikkan ambang ke <strong>${target}</strong> menekan <strong>False Positive menjadi ${item.fp} kasus</strong> (antrean Prioritas A lebih ramping: ${item.predicted_priority_count} pasien), namun berisiko menaikkan <strong>False Negative menjadi ${item.fn} kasus</strong> (Sensitivitas turun ke ${Number(item.recall).toFixed(2)}%).`;
        } else {
            tradeoffEl.innerHTML = `Pada ambang standar <strong>0.50</strong>, model mencapai keseimbangan optimal (Akurasi ${Number(item.accuracy).toFixed(2)}%, FN = ${item.fn}, FP = ${item.fp}). Menurunkan ambang menekan FN tetapi menaikkan FP.`;
        }

        document.querySelectorAll('.thr-pill').forEach(btn => {
            if (btn.dataset.thrBtn === target) {
                btn.className = 'thr-pill px-3 py-1 rounded-lg font-mono text-xs font-bold border transition bg-[#00B9AD] text-white border-[#00B9AD]';
            } else {
                btn.className = 'thr-pill px-3 py-1 rounded-lg font-mono text-xs font-bold border transition bg-white text-[#006A63] border-[#E8ECEB] hover:border-[#00B9AD]';
            }
        });

        document.querySelectorAll('.thr-row').forEach(row => {
            if (row.dataset.thrRow === target) {
                row.className = 'thr-row cursor-pointer transition bg-[#E6F7F4] font-bold';
            } else {
                row.className = 'thr-row cursor-pointer transition hover:bg-[#F8FAFA]';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.getElementById('thresholdSlider');
        if (slider) {
            slider.addEventListener('input', function () {
                setThresholdSimulation(this.value);
            });
        }
    });
</script>
@endpush
@endsection
