@extends('layouts.app')

@section('title', 'Riwayat Antrean Global')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman Riwayat Global -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Riwayat & Statistik Antrean Global</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Lihat dan pantau seluruh data nomor antrean yang diterbitkan oleh perawat di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.statistik') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-[#00B9AD] bg-white text-[#006A63] hover:bg-[#E6F7F4] text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                <span>Analitik Lengkap</span>
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-[#FEE2E2] border border-[#FCA5A5] border-l-4 border-l-[#DC2626] text-xs text-[#991B1B] space-y-1 shadow-sm">
            <div class="font-bold text-sm">Pembaruan Data Antrean Gagal</div>
            <ul class="list-disc list-inside space-y-0.5 font-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2 KOLOM DI BAGIAN ATAS: BAR CHART & DONUT CHART                           -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom 1: Bar Chart Distribusi Antrean Mingguan (Dinamis dari Database) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <div>
                        <h3 class="font-bold text-base text-[#0F1E1D]">Distribusi Antrean Mingguan</h3>
                        <p class="text-xs text-[#3C4947] font-medium">Volume penerbitan antrean per hari kerja di Poli Jantung</p>
                    </div>
                    <span class="self-start sm:self-auto px-2.5 py-1 rounded-lg bg-[#E6F7F4] text-[#006A63] font-bold text-xs border border-[#00B9AD]/30">7 Hari Terakhir</span>
                </div>

                <!-- Bar Visualizer Dinamis -->
                <div class="h-48 pt-6 flex items-end justify-between gap-2 sm:gap-4 px-2 sm:px-4 border-b border-[#E8ECEB]">
                    @foreach($weeklyData as $bar)
                        @php
                            $isToday = $bar['is_today'];
                            $isPeak = $bar['is_peak'];
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 relative group">
                            @if($isPeak && $bar['count'] > 0)
                                <span class="text-[10px] font-bold text-[#006A63] bg-[#E6F7F4] px-1.5 py-0.5 rounded border border-[#00B9AD]/30 -mb-1">Puncak</span>
                            @endif
                            <div class="text-[11px] font-bold text-[#0F1E1D]">{{ $bar['count'] }}</div>
                            <div class="w-full rounded-t-lg transition-all duration-300 {{ $isToday ? 'bg-[#00B9AD] shadow-sm' : ($isPeak ? 'bg-[#006A63]' : 'bg-[#6AF9E2]') }}"
                                 style="height: {{ $bar['height_pct'] }}px; min-height: 14px;">
                            </div>
                            <span class="text-[11px] font-bold {{ $isToday ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}">
                                {{ $bar['day'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-[#3C4947] font-semibold">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
                    <span>Total antrean ({{ $periodeLabel }}): <strong>{{ $totalAntrean }} tiket</strong> • Hari ini: <strong>{{ $totalHariIni }}</strong></span>
                </div>
                <div class="bg-[#F8FAFA] px-3 py-1 rounded-lg font-bold text-[#006A63] border border-[#E8ECEB]">
                    Total Keseluruhan: <strong>{{ $totalKeseluruhan }}</strong>
                </div>
            </div>
        </div>

        <!-- Kolom 2: Donut Chart Kategori Antrean Dinamis -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Kategori Antrean</h3>
                <p class="text-xs text-[#3C4947] font-medium">Proporsi kategori prioritas antrean</p>

                <div class="py-5 flex items-center justify-center">
                    <div class="relative w-36 h-36 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-[#E8ECEB]" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            @if($totalAntrean > 0)
                                <path class="text-[#059669]" stroke-dasharray="{{ $persenReguler }}, 100" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                <path class="text-[#EA580C]" stroke-dashoffset="-{{ $persenReguler }}" stroke-dasharray="{{ $persenPrioritasTinggi }}, 100" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-extrabold text-2xl text-[#0F1E1D]">{{ $totalAntrean }}</span>
                            <span class="text-[10px] text-[#2D3B39] font-bold text-center px-2">{{ $periodeLabel }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFEDD5] border border-[#FB923C]" style="white-space: nowrap;">
                    <div class="flex items-center gap-2" style="white-space: nowrap;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #EA580C; display: inline-block; flex-shrink: 0;"></span>
                        <span class="text-[#9A3412] font-bold" style="white-space: nowrap;">Prioritas (A)</span>
                    </div>
                    <span class="font-extrabold text-[#9A3412]" style="white-space: nowrap;">{{ $antreanPrioritasTinggi }} ({{ $persenPrioritasTinggi }}%)</span>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#ECFDF5] border border-[#34D399]" style="white-space: nowrap;">
                    <div class="flex items-center gap-2" style="white-space: nowrap;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #059669; display: inline-block; flex-shrink: 0;"></span>
                        <span class="text-[#065F46] font-bold" style="white-space: nowrap;">Reguler (B)</span>
                    </div>
                    <span class="font-extrabold text-[#065F46]" style="white-space: nowrap;">{{ $antreanReguler }} ({{ $persenReguler }}%)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm space-y-4">
        <form method="GET" action="{{ route('admin.antrean.riwayat') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2D3B39]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nomor antrean, nama pasien, ID pasien, atau nama perawat..."
                       class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-medium text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition duration-150">
            </div>

            <div class="w-full sm:w-auto">
                <select name="kategori"
                        onchange="this.form.submit()"
                        class="w-full sm:w-auto px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] outline-none">
                    <option value="">Semua Kategori</option>
                    <option value="A" {{ $kategori === 'A' ? 'selected' : '' }}>Prioritas (A)</option>
                    <option value="B" {{ $kategori === 'B' ? 'selected' : '' }}>Reguler (B)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 sm:inline-flex gap-1 sm:gap-0 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] p-1 text-xs font-bold w-full sm:w-auto text-center">
                <a href="{{ route('admin.antrean.riwayat', array_merge(request()->query(), ['periode' => 'semua'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'semua' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Semua
                </a>
                <a href="{{ route('admin.antrean.riwayat', array_merge(request()->query(), ['periode' => 'hari_ini'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'hari_ini' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Hari Ini
                </a>
                <a href="{{ route('admin.antrean.riwayat', array_merge(request()->query(), ['periode' => 'minggu_ini'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'minggu_ini' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Minggu Ini
                </a>
                <a href="{{ route('admin.antrean.riwayat', array_merge(request()->query(), ['periode' => 'bulan_ini'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'bulan_ini' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Bulan Ini
                </a>
            </div>

            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#00B9AD] hover:bg-[#008F85] text-white rounded-xl text-xs font-bold transition duration-150 shadow-sm">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Catatan Ringkas Evaluasi Simulasi -->
    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#E6F7F4]/70 border border-[#E8ECEB] text-xs text-[#006A63] font-medium">
        <svg class="w-4 h-4 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span>Kategori antrean yang tercatat merupakan hasil evaluasi simulasi operasional dan bukan diagnosis medis.</span>
    </div>

    <!-- Tabel Data Riwayat Antrean Global -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E8ECEB] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="font-bold text-base text-[#0F1E1D]">Data Riwayat Antrean Pasien</h2>
                <span class="inline-flex items-center gap-1.5 text-xs text-[#006A63] bg-[#E6F7F4] px-3 py-1 rounded-full font-bold border border-[#00B9AD]/30">
                    <span class="w-2 h-2 rounded-full bg-[#00B9AD] animate-pulse"></span>
                    <span>Admin Central View</span>
                </span>
            </div>

            <!-- Live Client-side Instant Filter Box -->
            <div class="flex items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <input type="text"
                           id="adminTableFilter"
                           placeholder="Filter instan baris tabel..."
                           class="w-full pl-8 pr-3 py-1.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition">
                    <svg class="w-3.5 h-3.5 text-[#2D3B39] absolute left-2.5 top-2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <span class="hidden md:inline text-xs font-bold text-[#2D3B39]">
                    Total ({{ $periodeLabel }}): {{ $totalSesuaiFilter }} Berkas @if($totalSesuaiFilter !== $totalKeseluruhan) (Keseluruhan: {{ $totalKeseluruhan }}) @endif
                </span>
            </div>
        </div>

        @if($queues->isEmpty())
            <div class="py-16 px-4 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center mb-3 border border-[#00B9AD]/20">
                    <svg class="w-8 h-8 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Tidak Ada Rekaman Antrean</h3>
                <p class="text-xs text-[#3C4947] mt-1 max-w-sm font-medium">
                    Tidak ditemukan data antrean dengan kata kunci atau filter yang Anda tentukan.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                            <th class="py-3.5 px-4">No. Pemeriksaan</th>
                            <th class="py-3.5 px-4">Pasien & NIK</th>
                            <th class="py-3.5 px-4">ID Pasien</th>
                            <th class="py-3.5 px-4">Tanggal & Waktu</th>
                            <th class="py-3.5 px-4">Petugas Perawat</th>
                            <th class="py-3.5 px-4">Kategori Antrean</th>
                            <th class="py-3.5 px-4">Nomor Antrean</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="adminTableBody" class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                        @foreach($queues as $q)
                            @php
                                $exam = $q->examination;
                                $patient = $exam?->patient;
                                $nurse = $exam?->user;
                                $isHigh = ($q->queue_category === 'A');
                                $examCode = 'PRS-' . str_pad($q->examination_id, 6, '0', STR_PAD_LEFT);
                            @endphp
                            <tr class="hover:bg-[#F8FAFA] transition duration-150">
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">{{ $examCode }}</td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="font-bold text-[#0F1E1D] text-sm" style="white-space: nowrap;">{{ $patient?->display_name ?? '-' }}</div>
                                    <div class="font-mono text-[11px] text-[#3C4947] font-semibold" style="white-space: nowrap;">NIK: {{ $patient?->masked_nik ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">{{ $patient?->patient_code ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-[#0F1E1D]" style="white-space: nowrap; vertical-align: middle;">
                                    @php $queueTime = $q->generated_at ?? $q->created_at; @endphp
                                    <div class="font-semibold" style="white-space: nowrap;">{{ $queueTime->translatedFormat('d M Y') }}</div>
                                    <div class="font-mono text-[11px] text-[#2D3B39]" style="white-space: nowrap;">{{ $queueTime->format('H:i') }} WIB</div>
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="font-bold text-[#0F1E1D]" style="white-space: nowrap;">{{ $nurse?->name ?? 'Perawat' }}</div>
                                    <div class="text-[10px] text-[#006A63] font-semibold" style="white-space: nowrap;">Poli Jantung</div>
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    @if($isHigh)
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold" style="gap: 6px; padding: 6px 14px; font-size: 12px; line-height: 1; background-color: #FFEDD5; color: #9A3412; border: 1px solid #FB923C;">
                                            <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #EA580C; display: inline-block; flex-shrink: 0;"></span>
                                            Prioritas (A)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold" style="gap: 6px; padding: 6px 14px; font-size: 12px; line-height: 1; background-color: #ECFDF5; color: #065F46; border: 1px solid #34D399;">
                                            <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #059669; display: inline-block; flex-shrink: 0;"></span>
                                            Reguler (B)
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono font-black text-base {{ $isHigh ? 'text-[#9A3412]' : 'text-[#065F46]' }}" style="white-space: nowrap; vertical-align: middle;">{{ $q->queue_number }}</td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    @php $isFailedStatus = in_array($q->status, ['failed', 'cancelled_before_processing'], true); @endphp
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 text-[11px] px-2.5 py-0.5 border {{ $isFailedStatus ? 'text-[#991B1B] bg-[#FEE2E2] border-[#FCA5A5]' : 'text-[#166534] bg-[#DCFCE7] border-[#86EFAC]' }}">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background-color: {{ $isFailedStatus ? '#DC2626' : '#15803D' }}; display: inline-block; flex-shrink: 0;"></span>
                                        <span>{{ ucfirst($q->status) }}</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="inline-flex items-center justify-end gap-1.5" style="white-space: nowrap;">
                                        <!-- Tombol Edit Antrean -->
                                        <button type="button"
                                                onclick='openEditQueueModal({{ $q->id }}, @json($q->queue_number), @json($q->queue_category), @json($q->status))'
                                                title="Edit Status & Kategori Antrean"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#00B9AD] text-[#006A63] hover:bg-[#00B9AD] hover:text-white text-xs font-bold transition shadow-sm btn-hover-lift"
                                                style="white-space: nowrap;">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span style="white-space: nowrap;">Edit</span>
                                        </button>

                                        <!-- Tombol Cetak Antrean -->
                                        <a href="{{ route('admin.antrean.hasil', $q->id) }}"
                                           target="_blank"
                                           data-no-loader
                                           title="Cetak Tiket Antrean Resmi"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#006A63] hover:bg-[#004D46] text-white text-xs font-bold transition shadow-sm btn-hover-lift"
                                           style="white-space: nowrap;">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            <span style="white-space: nowrap;">Cetak</span>
                                        </a>

                                        <!-- Tombol Hapus Antrean -->
                                        <button type="button"
                                                onclick='openDeleteQueueModal({{ $q->id }}, @json($q->queue_number))'
                                                title="Hapus Rekaman Antrean"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#BA1A1A]/40 text-[#BA1A1A] hover:bg-[#FFDAD6]/40 text-xs font-bold transition shadow-sm"
                                                style="white-space: nowrap;">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span style="white-space: nowrap;">Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="px-4 py-3.5 border-t border-[#E8ECEB] bg-white">
                {{ $queues->links() }}
            </div>
        @endif
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL EDIT KATEGORI & STATUS ANTREAN                                      -->
    <!-- ========================================================================= -->
    <div id="editQueueModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 max-w-md w-[95%] sm:w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#E8ECEB] space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-[#E8ECEB]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center border border-[#00B9AD]/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-base text-[#0F1E1D]">Edit Rekaman Antrean</h2>
                        <p class="text-xs text-[#006A63] font-semibold font-mono" id="editModalQueueNum">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditQueueModal()" class="w-8 h-8 rounded-full bg-[#F8FAFA] hover:bg-[#E8ECEB] text-[#3C4947] flex items-center justify-center text-lg font-bold transition">
                    &times;
                </button>
            </div>

            <form id="editQueueForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Kategori Antrean *</label>
                    <select name="queue_category" id="edit_queue_category" required
                            class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] outline-none">
                        <option value="A">Prioritas (A)</option>
                        <option value="B">Reguler (B)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Status Pemrosesan *</label>
                    <select name="status" id="edit_status" required
                            class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] outline-none">
                        <option value="generated">Generated (Tiket Terbit)</option>
                        <option value="processing">Processing (Sedang Diproses)</option>
                        <option value="draft">Draft (Draf)</option>
                        <option value="failed">Failed (Gagal)</option>
                        <option value="cancelled_before_processing">Cancelled (Dibatalkan)</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-[#E8ECEB] flex flex-wrap items-center justify-between gap-3">
                    <a id="editModalPrintBtn" href="#" target="_blank" data-no-loader class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#006A63] hover:bg-[#004D46] text-white font-bold text-xs shadow-sm btn-hover-lift">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Tiket</span>
                    </a>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="closeEditQueueModal()" class="px-4 py-2 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] font-bold text-xs hover:bg-[#F8FAFA] btn-hover-lift">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm btn-hover-lift">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL KONFIRMASI HAPUS ANTREAN                                            -->
    <!-- ========================================================================= -->
    <div id="deleteQueueModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 max-w-md w-[95%] sm:w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#BA1A1A]/30 space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-[#FFDAD6] text-[#BA1A1A] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-base text-[#0F1E1D]">Hapus Nomor Antrean?</h2>
                    <p class="text-xs text-[#3C4947] font-medium">Tindakan ini akan menghapus tiket antrean dari sistem</p>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#FFDAD6]/30 border border-[#BA1A1A]/30 text-xs text-[#BA1A1A] leading-relaxed font-semibold">
                Anda akan menghapus rekaman antrean:
                <div class="mt-2 font-bold text-lg text-[#0F1E1D] font-mono" id="deleteQueueNumText">-</div>
                <div class="mt-2 text-[11px] text-[#3C4947] font-medium">
                    Tindakan ini akan dicatat ke dalam audit log sistem.
                </div>
            </div>

            <form id="deleteQueueForm" method="POST" action="" class="flex items-center justify-end gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteQueueModal()" class="px-4 py-2.5 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] font-bold text-xs hover:bg-[#F8FAFA] btn-hover-lift">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#BA1A1A] hover:bg-red-800 text-white font-bold text-xs shadow-sm transition btn-hover-lift">
                    Ya, Hapus Rekaman
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openEditQueueModal(id, queueNumber, category, status) {
        document.getElementById('editQueueModal').classList.remove('hidden');
        document.getElementById('editQueueForm').action = `{{ url('/admin/antrean') }}/${id}`;
        document.getElementById('editModalQueueNum').innerText = `Nomor Antrean: ${queueNumber}`;
        document.getElementById('edit_queue_category').value = category;
        document.getElementById('edit_status').value = status;
        const printBtn = document.getElementById('editModalPrintBtn');
        if (printBtn) {
            printBtn.setAttribute('href', `{{ url('/admin/antrean/hasil') }}/${id}`);
        }
    }

    function closeEditQueueModal() {
        document.getElementById('editQueueModal').classList.add('hidden');
    }

    function openDeleteQueueModal(id, queueNumber) {
        document.getElementById('deleteQueueModal').classList.remove('hidden');
        document.getElementById('deleteQueueForm').action = `{{ url('/admin/antrean') }}/${id}`;
        document.getElementById('deleteQueueNumText').innerText = queueNumber;
    }

    function closeDeleteQueueModal() {
        document.getElementById('deleteQueueModal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterInput = document.getElementById('adminTableFilter');
        const tableBody = document.getElementById('adminTableBody');
        if (filterInput && tableBody) {
            filterInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();
                tableBody.querySelectorAll('tr').forEach(row => {
                    const text = row.innerText.toLowerCase();
                    row.style.display = text.includes(term) ? '' : 'none';
                });
            });
        }
    });
</script>
@endpush
@endsection
