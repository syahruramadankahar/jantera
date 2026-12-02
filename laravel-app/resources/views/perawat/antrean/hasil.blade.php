@extends('layouts.app')

@section('title', 'Hasil Evaluasi Antrean')

@section('content')
@php
    $patient = $queue->examination?->patient;
    $nurse = $queue->examination?->user;
    $isPriorityHigh = ($queue->queue_category === 'A');
    $categoryLabel = $isPriorityHigh ? 'Prioritas (Kategori A)' : 'Reguler (Kategori B)';
    $categoryDesc = $isPriorityHigh
        ? 'Pasien mendapatkan antrean prioritas poli jantung agar dapat diperiksa lebih cepat oleh dokter spesialis.'
        : 'Pasien diarahkan ke alur antrean penanganan reguler poliklinik jantung.';
    $allocationLane = $isPriorityHigh ? 'Poli Jantung (Jalur Prioritas A)' : 'Poli Jantung (Jalur Reguler B)';
    $factorsList = (isset($allFactors) && is_array($allFactors) && count($allFactors) > 0)
        ? $allFactors
        : \App\Services\PredictionApiService::resolveFactorsForExamination($queue->examination);
    $maxAbsContribution = 0.0;
    foreach ($factorsList as $fItem) {
        $absVal = abs((float) ($fItem['contribution'] ?? 0));
        if ($absVal > $maxAbsContribution) {
            $maxAbsContribution = $absVal;
        }
    }
    if ($maxAbsContribution <= 0) {
        $maxAbsContribution = 1.0;
    }
@endphp

<div class="space-y-6">

    <!-- Komponen Peringatan Klinis Permanen -->
    @include('components.system-disclaimer-alert')

    <!-- Banner Pemrosesan Berhasil -->
    <div class="bg-white rounded-xl border border-[#E8ECEB] border-l-4 border-l-[#00B9AD] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.04)] flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-interactive">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-[#15803D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-[-0.6px] text-[#0F1E1D]">Pemrosesan Berhasil</h1>
                <p class="text-[13px] text-[#2D3B39] font-normal mt-0.5">
                    Kategori dan nomor antrean telah resmi diterbitkan dan tercatat dalam basis data sistem JANTERA.
                </p>
            </div>
        </div>
        <div class="flex items-center sm:flex-col sm:items-end justify-between gap-1 text-xs">
            <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-3 py-1 bg-[#DCFCE7] border border-[#86EFAC] text-[#166534]">
                <span class="w-2 h-2 rounded-full bg-[#15803D] animate-pulse"></span>
                <span>Status: Tersimpan</span>
            </span>
            <span class="text-[#2D3B39] font-mono font-semibold text-[11px]">
                Disimpan: {{ $queue->created_at->translatedFormat('d F Y, H:i') }} WIB
            </span>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- CARD UTAMA: TIKET ANTREAN, KATEGORI & NOMOR ANTREAN                       -->
    <!-- ========================================================================= -->
    <div id="printableTicket" class="bg-white rounded-2xl border border-[#E8ECEB] shadow-[0_4px_16px_rgba(0,106,99,0.06)] overflow-hidden relative">
        <div class="w-full h-1.5" style="background: {{ $isPriorityHigh ? 'linear-gradient(90deg, #DC2626 0%, #EA580C 60%, #FB923C 100%)' : 'linear-gradient(90deg, #00B9AD 0%, #059669 60%, #006A63 100%)' }};"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                <!-- Kolom Kiri: Kategori Antrean & Alokasi -->
                <div class="space-y-4 md:pr-6 border-b md:border-b-0 md:border-r border-[#E8ECEB] pb-6 md:pb-0 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-[#2D3B39] tracking-[0.55px] uppercase">KATEGORI ANTREAN</span>
                            <svg class="w-5 h-5 {{ $isPriorityHigh ? 'text-[#EA580C]' : 'text-[#00B9AD]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </div>

                        <!-- Badge Kategori Ukuran Besar & Menonjol -->
                        <div>
                            @if($isPriorityHigh)
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-2.5 px-4 py-2 text-base sm:text-lg shadow-sm bg-[#FFEDD5] text-[#9A3412] border border-[#FB923C]">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#EA580C] flex-shrink-0"></span>
                                    <span>{{ $categoryLabel }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-2.5 px-4 py-2 text-base sm:text-lg shadow-sm bg-[#ECFDF5] text-[#065F46] border border-[#34D399]">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#059669] flex-shrink-0"></span>
                                    <span>{{ $categoryLabel }}</span>
                                </span>
                            @endif
                        </div>

                        <p class="text-[13px] text-[#2D3B39] font-normal leading-relaxed">
                            {{ $categoryDesc }}
                        </p>
                    </div>

                    <div class="space-y-3 pt-2">
                        <!-- Indikator Visual Level Urgensi Triase -->
                        <div class="p-3.5 bg-[#F8FAFA] rounded-xl border border-[#E8ECEB] space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold text-[#0F1E1D]">
                                <span class="text-[#2D3B39] uppercase tracking-[0.55px] text-[10px]">Level Urgensi Triase Antrean</span>
                                <span class="font-bold text-[11px] {{ $isPriorityHigh ? 'text-[#C2410C]' : 'text-[#065F46]' }}">
                                    {{ $isPriorityHigh ? 'Jalur Cepat (Prioritas Segera)' : 'Jalur Terjadwal (Reguler)' }}
                                </span>
                            </div>
                            <div class="w-full bg-[#E8ECEB] rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full transition-all duration-500 {{ $isPriorityHigh ? 'w-full bg-[#EA580C]' : 'w-1/2 bg-[#059669]' }}"></div>
                            </div>
                        </div>

                        <!-- Alokasi Jalur -->
                        <div class="p-3 bg-[#F8FAFA] rounded-xl border border-[#E8ECEB] flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs">
                            <span class="text-[#2D3B39] font-semibold">Jalur Alokasi:</span>
                            <span class="font-bold {{ $isPriorityHigh ? 'text-[#9A3412]' : 'text-[#006A63]' }} flex items-center gap-1.5 text-xs sm:text-sm">
                                <svg class="w-4 h-4 {{ $isPriorityHigh ? 'text-[#EA580C]' : 'text-[#00B9AD]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                                <span>{{ $allocationLane }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Nomor Antrean Utama -->
                <div class="rounded-2xl p-6 sm:p-7 flex flex-col items-center justify-center text-center relative overflow-hidden"
                     style="{{ $isPriorityHigh ? 'background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%); border: 1.5px solid #EA580C;' : 'background: linear-gradient(135deg, #ECFDFA 0%, #E0F7F5 100%); border: 1.5px solid #00B9AD;' }}">
                    <div class="w-full flex items-center justify-between text-xs mb-2">
                        <span class="text-[11px] font-bold {{ $isPriorityHigh ? 'text-[#9A3412]' : 'text-[#006A63]' }} tracking-[0.55px] uppercase">NOMOR ANTREAN RESMI</span>
                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[10px] {{ $isPriorityHigh ? 'bg-[#EA580C] text-white' : 'bg-[#00B9AD] text-white' }} shadow-sm">Aktif Hari Ini</span>
                    </div>

                    <!-- Nomor Antrean Raksasa -->
                    <div class="my-4 font-bold text-5xl sm:text-7xl tracking-[-0.64px] {{ $isPriorityHigh ? 'text-[#EA580C]' : 'text-[#008F85]' }}">
                        {{ $queue->queue_number }}
                    </div>

                    <div class="text-xs font-mono font-semibold text-[#2D3B39]">
                        Diterbitkan: {{ $queue->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </div>

                    <div class="mt-4 pt-3.5 border-t {{ $isPriorityHigh ? 'border-[#FDBA74]' : 'border-[#99E2DC]' }} w-full flex items-center justify-between text-xs">
                        <span class="text-[#2D3B39] font-semibold">Petugas Pemroses:</span>
                        <span class="font-bold {{ $isPriorityHigh ? 'text-[#9A3412]' : 'text-[#006A63]' }} flex items-center gap-1.5">
                            <svg class="w-4 h-4 {{ $isPriorityHigh ? 'text-[#C2410C]' : 'text-[#006A63]' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="truncate max-w-[120px] sm:max-w-none">{{ $nurse?->name ?? 'Perawat Poli Jantung' }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer Validasi & Integritas Sesi -->
            <div class="pt-4 border-t border-[#E8ECEB] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#2D3B39] font-semibold">
                <div class="flex items-center gap-1.5 font-mono text-xs text-[#006A63]">
                    <svg class="w-4 h-4 text-[#006A63] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Kunci Integritas: JNTR-{{ $queue->created_at->format('Ymd') }}-{{ $queue->queue_number }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-[#065F46] font-bold">
                    <svg class="w-4 h-4 text-[#059669] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>13 Data Klinis Tervalidasi Otomatis</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- CARD: FAKTOR PEMERIKSAAN (SELURUH 13 ATRIBUT KLINIS)                      -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.04)] space-y-5 card-interactive">
        <!-- A. Header Kartu -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-[#E8ECEB]">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h2 class="font-bold text-base sm:text-lg text-[#0F1E1D]">
                        Kontribusi Seluruh 13 Atribut Klinis pada Kategori Antrean
                    </h2>
                </div>
                <p class="text-[13px] text-[#2D3B39] font-normal leading-relaxed sm:pl-11">
                    Urutan kontribusi matematis atribut pemeriksaan pasien pada model Regresi Logistik (diurutkan dari pengaruh terbesar hingga terkecil).
                </p>
            </div>
            <span class="self-start inline-flex items-center whitespace-nowrap rounded-full font-semibold px-3.5 py-1.5 text-xs bg-[#E0F7F5] text-[#006A63] border border-[#99E2DC] shrink-0">
                13 Atribut Dianalisis
            </span>
        </div>

        <!-- B. Kotak Keterangan Anti-Salah Tafsir -->
        <div class="bg-[#FFF7ED] border-l-4 border-l-[#EA580C] border-y border-r border-[#FDBA74] rounded-r-xl p-4 text-[13px] text-[#0F1E1D] leading-relaxed">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-[#C2410C] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>
                    <strong class="font-bold text-[#0F1E1D]">Cara Membaca (Agar Tidak Salah Tafsir):</strong>
                    Angka dan arah batang di bawah ini hanya menunjukkan bagaimana model matematis (Regresi Logistik) menimbang 13 atribut pemeriksaan untuk menentukan <strong class="font-bold text-[#0F1E1D]">urutan antrean</strong>, <strong class="font-bold text-[#0F1E1D]">bukan</strong> hubungan sebab-akibat medis dan <strong class="font-bold text-[#0F1E1D]">bukan</strong> diagnosis penyakit. Nilai bertanda <strong class="font-bold text-[#9A3412]">(+)</strong> berwarna oranye mendorong skor ke arah <strong class="font-bold text-[#9A3412]">Prioritas (A)</strong>, sedangkan nilai bertanda <strong class="font-bold text-[#065F46]">(-)</strong> berwarna hijau toska mendorong skor ke arah <strong class="font-bold text-[#065F46]">Reguler (B)</strong>. Keputusan medis sepenuhnya tetap berada pada dokter dan tenaga kesehatan.
                </p>
            </div>
        </div>

        <!-- C. Daftar Seluruh 13 Atribut Terurut dari Dampak Terbesar ke Terkecil -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @foreach($factorsList as $idx => $factor)
                @php
                    $rank = $idx + 1;
                    $contrib = (float) ($factor['contribution'] ?? 0);
                    $direction = $factor['direction'] ?? ($contrib > 0 ? 'prioritas' : ($contrib < 0 ? 'reguler' : 'netral'));
                    $isTopThree = $rank <= 3;
                    $barPct = $direction === 'netral'
                        ? 0
                        : min(100, max(6, (int) round((abs($contrib) / $maxAbsContribution) * 100)));
                    $formattedScore = $direction === 'netral'
                        ? '0,0000'
                        : (($contrib > 0 ? '+' : '-') . number_format(abs($contrib), 4, ',', '.'));
                @endphp
                <div class="rounded-xl border p-4 transition duration-150 {{ $isTopThree ? ($direction === 'prioritas' ? 'bg-[#FFFBF7] border-[#FDBA74] border-l-4 border-l-[#EA580C]' : ($direction === 'reguler' ? 'bg-[#F4FBF9] border-[#99E2DC] border-l-4 border-l-[#008F85]' : 'bg-[#F8FAFA] border-[#CBD5E1] border-l-4 border-l-[#475569]')) : 'bg-[#F8FAFA] border-[#E8ECEB]' }}">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center flex-shrink-0 {{ $isTopThree ? 'bg-[#0F1E1D] text-white' : 'bg-white border border-[#CBD5D3] text-[#0F1E1D]' }}">
                                {{ $rank }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h3 class="font-bold text-xs sm:text-[13px] text-[#0F1E1D] leading-snug">
                                        {{ $factor['label'] ?? $factor['feature'] }}
                                    </h3>
                                    @if($isTopThree)
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2 py-0.5 text-[10px] bg-[#FEF3C7] text-[#92400E] border border-[#FCD34D]">
                                            Pengaruh Utama
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-[#2D3B39] mt-0.5">
                                    Nilai pasien: <strong class="font-bold text-[#0F1E1D]">{{ $factor['patient_value'] ?? '-' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 space-y-2">
                        <div class="w-full h-2.5 rounded-full bg-[#E8ECEB] overflow-hidden">
                            @if($direction === 'prioritas')
                                <div class="h-2.5 rounded-full bg-[#EA580C]" style="width: {{ $barPct }}%;"></div>
                            @elseif($direction === 'reguler')
                                <div class="h-2.5 rounded-full bg-[#008F85]" style="width: {{ $barPct }}%;"></div>
                            @else
                                <div class="h-2.5 rounded-full bg-[#64748B]" style="width: 0%;"></div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold text-[#2D3B39]">
                                Atribut: {{ $factor['feature'] ?? '-' }}
                            </span>
                            @if($direction === 'prioritas')
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[11px] bg-[#FFEDD5] text-[#9A3412] border border-[#FB923C] font-mono">
                                    {{ $formattedScore }} • Ke Arah Prioritas (A)
                                </span>
                            @elseif($direction === 'reguler')
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[11px] bg-[#ECFDF5] text-[#065F46] border border-[#34D399] font-mono">
                                    {{ $formattedScore }} • Ke Arah Reguler (B)
                                </span>
                            @else
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[11px] bg-[#F1F5F9] text-[#3C4947] border border-[#CBD5E1] font-mono">
                                    0,0000 • Netral
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- CARD: INFORMASI PASIEN SIMULASI                                          -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] space-y-4 card-interactive">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-[#E8ECEB] gap-2">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h10M7 12h10M7 17h6"/></svg>
                <h2 class="font-bold text-base sm:text-lg text-[#0F1E1D]">Informasi Pasien Rekam Medis</h2>
            </div>
            <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1 text-xs text-[#166534] bg-[#DCFCE7] border border-[#86EFAC] px-3 py-1">
                <svg class="w-3.5 h-3.5 text-[#15803D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>13 Data Pemeriksaan Telah Terproses</span>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB]">
                <span class="text-[11px] font-bold text-[#2D3B39] uppercase tracking-[0.55px]">NOMOR INDUK KEPENDUDUKAN (NIK)</span>
                <div class="font-mono font-bold text-base text-[#0F1E1D] mt-1">{{ $patient?->masked_nik ?? '-' }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">Data Rekam Medis Simulasi</div>
            </div>

            <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB]">
                <span class="text-[11px] font-bold text-[#2D3B39] uppercase tracking-[0.55px]">ID REKAM MEDIS (KODE PASIEN)</span>
                <div class="font-mono font-bold text-base text-[#006A63] mt-1">{{ $patient?->patient_code ?? '-' }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">Master Record Database Terverifikasi</div>
            </div>

            <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB]">
                <span class="text-[11px] font-bold text-[#2D3B39] uppercase tracking-[0.55px]">NAMA PASIEN</span>
                <div class="font-bold text-base text-[#0F1E1D] mt-1">{{ $patient?->display_name ?? '-' }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">Pasien Poli Jantung (Mode Simulasi)</div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi Navigasi & Cetak Tiket (Tersusun Simetris di Tengah) -->
    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center justify-center gap-3 sm:gap-4 pt-2">
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.antrean.riwayat') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-xs font-bold text-[#006A63] bg-white border border-[#00B9AD] hover:bg-[#E6F7F4] shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Riwayat Antrean</span>
            </a>

            <button type="button"
                    data-no-loader
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#F57C00] hover:bg-[#E65100] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Tiket Antrean</span>
            </button>

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <span>Dashboard Admin</span>
            </a>
        @else
            <a href="{{ route('perawat.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-xs font-bold text-[#006A63] bg-white border border-[#00B9AD] hover:bg-[#E6F7F4] shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Dashboard</span>
            </a>

            <button type="button"
                    data-no-loader
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#F57C00] hover:bg-[#E65100] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Tiket Antrean</span>
            </button>

            <a href="{{ route('perawat.antrean.proses') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Proses Pasien Lain</span>
            </a>
        @endif
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden !important;
    }
    #printableTicket, #printableTicket * {
        visibility: visible !important;
    }
    #printableTicket {
        position: fixed !important;
        left: 50% !important;
        top: 20px !important;
        transform: translateX(-50%) !important;
        width: 100% !important;
        max-width: 600px !important;
        border: 2px solid #000 !important;
        box-shadow: none !important;
        background: #fff !important;
        color: #000 !important;
    }
    #printableTicket .bg-\[\#E6F7F4\],
    #printableTicket .bg-\[\#E0F7F5\] {
        background: #f9f9f9 !important;
        border: 1px solid #000 !important;
    }
    #printableTicket .text-\[\#006A63\],
    #printableTicket .text-\[\#00B9AD\] {
        color: #000 !important;
    }
}
</style>
@endsection
