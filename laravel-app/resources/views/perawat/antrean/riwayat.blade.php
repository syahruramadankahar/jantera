@extends('layouts.app')

@section('title', 'Riwayat Antrean Perawat')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman & Ringkasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Riwayat Antrean</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Lihat seluruh data antrean pasien yang telah diproses oleh akun Anda di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('perawat.antrean.proses') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                <span>Proses Antrean Baru</span>
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Metrik Riwayat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Kartu Total (Netral Primer) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#00B9AD] p-5 shadow-sm flex items-center justify-between card-interactive">
            <div>
                <span class="text-[11px] font-bold text-[#2D3B39] tracking-wider uppercase">TOTAL RIWAYAT</span>
                <div class="text-3xl font-extrabold text-[#0F1E1D] mt-1">{{ $totalBerkas }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">Akun Anda (sistem: {{ $totalKeseluruhanSistem }})</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- Kartu Nomor Antrean Terbit Hari Ini (Biru Klinis) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#0284C7] p-5 shadow-sm flex items-center justify-between card-interactive">
            <div>
                <span class="text-[11px] font-bold text-[#0369A1] tracking-wider uppercase">DIPROSES HARI INI</span>
                <div class="text-3xl font-extrabold text-[#0F1E1D] mt-1">{{ $totalHariIni }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">{{ $periodeLabel }}: {{ $totalPeriodeAktif }} berkas</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Kartu Kategori Prioritas (Oranye / Amber Tegas) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#EA580C] p-5 shadow-sm flex items-center justify-between card-interactive">
            <div>
                <span class="text-[11px] font-bold text-[#C2410C] tracking-wider uppercase">PRIORITAS (A)</span>
                <div class="text-3xl font-extrabold text-[#9A3412] mt-1">{{ $totalPrioritasTinggi }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-0.5 font-medium">{{ $periodeLabel }} (total akun: {{ $totalPrioritasKeseluruhan }})</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#FFEDD5] text-[#C2410C] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm space-y-4">
        <form method="GET" action="{{ route('perawat.antrean.riwayat') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            <!-- Input Cari ID / NIK / Nomor -->
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2D3B39]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama pasien, ID pasien, NIK simulasi, atau nomor antrean..."
                       class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-medium text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition duration-150">
            </div>

            <!-- Filter Dropdown Kategori -->
            <div class="w-full sm:w-auto">
                <select name="kategori"
                        onchange="this.form.submit()"
                        class="w-full sm:w-auto px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] outline-none">
                    <option value="">Semua Kategori</option>
                    <option value="A" {{ $kategori === 'A' ? 'selected' : '' }}>Prioritas (A)</option>
                    <option value="B" {{ $kategori === 'B' ? 'selected' : '' }}>Reguler (B)</option>
                </select>
            </div>

            <!-- Pills Filter Periode Waktu -->
            <div class="grid grid-cols-2 sm:inline-flex gap-1 sm:gap-0 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] p-1 text-xs font-bold w-full sm:w-auto text-center">
                <a href="{{ route('perawat.antrean.riwayat', array_merge(request()->query(), ['periode' => 'semua'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'semua' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Semua
                </a>
                <a href="{{ route('perawat.antrean.riwayat', array_merge(request()->query(), ['periode' => 'hari_ini'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'hari_ini' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Hari Ini
                </a>
                <a href="{{ route('perawat.antrean.riwayat', array_merge(request()->query(), ['periode' => 'minggu_ini'])) }}"
                   class="px-3 py-1.5 rounded-lg transition {{ $periode === 'minggu_ini' ? 'bg-[#00B9AD] text-white shadow-sm' : 'text-[#3C4947] hover:text-[#006A63]' }}">
                    Minggu Ini
                </a>
                <a href="{{ route('perawat.antrean.riwayat', array_merge(request()->query(), ['periode' => 'bulan_ini'])) }}"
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

    <!-- Tabel Data Riwayat Antrean -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E8ECEB] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="font-bold text-base text-[#0F1E1D]">Daftar Riwayat Antrean</h2>
                <span class="inline-flex items-center gap-1.5 text-xs text-[#006A63] bg-[#E6F7F4] px-3 py-1 rounded-full font-bold border border-[#00B9AD]/30">
                    <span class="w-2 h-2 rounded-full bg-[#00B9AD] animate-pulse"></span>
                    <span>Real-time Sync</span>
                </span>
            </div>
            
            <!-- Live Client-side Instant Filter Box -->
            <div class="flex items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <input type="text"
                           id="nurseTableFilter"
                           placeholder="Filter instan baris tabel..."
                           class="w-full pl-8 pr-3 py-1.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition">
                    <svg class="w-3.5 h-3.5 text-[#2D3B39] absolute left-2.5 top-2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <span class="hidden md:inline text-xs font-bold text-[#2D3B39]">
                    Total ({{ $periodeLabel }}): {{ $totalSesuaiFilter }} Berkas @if($totalSesuaiFilter !== $totalBerkas) (Akun: {{ $totalBerkas }}) @endif
                </span>
            </div>
        </div>

        @if($queues->isEmpty())
            <!-- Empty State -->
            <div class="py-16 px-4 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-2xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center mb-3 border border-[#00B9AD]/20">
                    <svg class="w-8 h-8 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Tidak Ada Rekaman Antrean</h3>
                <p class="text-xs text-[#3C4947] mt-1 max-w-sm font-medium">
                    Belum ada riwayat antrean yang cocok dengan kriteria filter yang Anda pilih.
                </p>
                <a href="{{ route('perawat.antrean.proses') }}"
                   class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Mulai Proses Antrean Baru</span>
                </a>
            </div>
        @else
            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                            <th class="py-3.5 px-4">No. Pemeriksaan</th>
                            <th class="py-3.5 px-4">Pasien & NIK</th>
                            <th class="py-3.5 px-4">ID Pasien</th>
                            <th class="py-3.5 px-4">Tanggal & Waktu</th>
                            <th class="py-3.5 px-4">Kategori Antrean</th>
                            <th class="py-3.5 px-4">Nomor Antrean</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="nurseTableBody" class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                        @foreach($queues as $q)
                            @php
                                $exam = $q->examination;
                                $patient = $exam?->patient;
                                $isHigh = ($q->queue_category === 'A');
                                $examCode = 'PRS-' . str_pad($q->examination_id, 6, '0', STR_PAD_LEFT);
                            @endphp
                            <tr class="hover:bg-[#F8FAFA] transition duration-150">
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $examCode }}
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="font-bold text-[#0F1E1D] text-sm" style="white-space: nowrap;">{{ $patient?->display_name ?? '-' }}</div>
                                    <div class="font-mono text-[11px] text-[#3C4947] font-semibold" style="white-space: nowrap;">NIK: {{ $patient?->masked_nik ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $patient?->patient_code ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-[#0F1E1D]" style="white-space: nowrap; vertical-align: middle;">
                                    @php $queueTime = $q->generated_at ?? $q->created_at; @endphp
                                    <div class="font-semibold" style="white-space: nowrap;">{{ $queueTime->translatedFormat('d M Y') }}</div>
                                    <div class="font-mono text-[11px] text-[#2D3B39]" style="white-space: nowrap;">{{ $queueTime->format('H:i') }} WIB</div>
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
                                <td class="py-3.5 px-4 font-mono font-black text-base {{ $isHigh ? 'text-[#9A3412]' : 'text-[#065F46]' }}" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $q->queue_number }}
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 text-[11px] text-[#166534] bg-[#DCFCE7] px-2.5 py-0.5 border border-[#86EFAC]">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #15803D; display: inline-block; flex-shrink: 0;"></span>
                                        <span>Berhasil</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="inline-flex items-center justify-end gap-2" style="white-space: nowrap;">
                                        <!-- Tombol Lihat Detail -->
                                        <button type="button"
                                                onclick='openDetailModal(@json($q))'
                                                class="px-3 py-1.5 rounded-lg border border-[#00B9AD] text-[#006A63] hover:bg-[#00B9AD] hover:text-white font-bold text-xs transition duration-150 btn-hover-lift"
                                                style="white-space: nowrap;">
                                            Detail Rekam Medis
                                        </button>

                                        <!-- Tombol Cetak Antrean -->
                                        <a href="{{ route('perawat.antrean.hasil', $q->id) }}"
                                           target="_blank"
                                           data-no-loader
                                           title="Cetak Tiket Antrean"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#006A63] hover:bg-[#004D46] text-white text-xs font-bold transition duration-150 shadow-sm btn-hover-lift"
                                           style="white-space: nowrap;">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            <span style="white-space: nowrap;">Cetak</span>
                                        </a>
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
    <!-- MODAL DETAIL PEMERIKSAAN & TIKET ANTREAN                                 -->
    <!-- ========================================================================= -->
    <div id="detailModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="relative w-[95%] sm:w-full max-w-4xl bg-white rounded-2xl border border-[#E8ECEB] shadow-2xl flex flex-col max-h-[90vh] overflow-hidden">
            <!-- Modal Header (Sticky) -->
            <div class="px-4 sm:px-6 py-4 bg-[#E6F7F4] border-b border-[#E8ECEB] text-[#0F1E1D] flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#006A63] flex items-center justify-center border border-[#00B9AD]/30 shrink-0 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-bold text-base text-[#0F1E1D]">Detail Pemeriksaan & Tiket Antrean</h2>
                            <span id="modalExamCodeBadge" class="px-2.5 py-0.5 rounded font-mono text-xs font-bold bg-white text-[#006A63] border border-[#00B9AD]/40">PRS-000000</span>
                        </div>
                        <p class="text-xs text-[#3C4947] font-medium">Informasi lengkap data pemeriksaan pasien dan nomor antrean yang diterbitkan</p>
                    </div>
                </div>
                <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-white hover:bg-[#F8FAFA] text-[#3C4947] border border-[#E8ECEB] flex items-center justify-center text-xl font-bold transition">
                    &times;
                </button>
            </div>

            <!-- Scrollable Body -->
            <div class="p-4 sm:p-6 overflow-y-auto flex-1 space-y-6">
                <!-- Grid Identitas Pasien & Tiket Hasil Antrean -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 bg-[#F8FAFA] rounded-2xl border border-[#E8ECEB] space-y-2.5">
                        <span class="font-bold text-[#006A63] uppercase block text-[10px] tracking-wider">IDENTITAS PASIEN</span>
                        <div class="text-[#3C4947]">Nama Pasien: <strong id="modalPatientName" class="text-sm font-bold text-[#0F1E1D]">-</strong></div>
                        <div class="text-[#3C4947]">NIK: <span id="modalPatientNik" class="font-mono font-bold text-[#0F1E1D]">-</span></div>
                        <div class="text-[#3C4947]">ID Pasien (RM): <span id="modalPatientCode" class="font-mono font-bold text-[#006A63]">-</span></div>
                        <div class="text-[#3C4947]">Petugas Pemroses: <span id="modalNurseName" class="font-semibold text-[#0F1E1D]">-</span></div>
                    </div>

                    <div class="p-4 bg-[#E0F7F5] rounded-2xl border border-[#B2EBF2] flex flex-col items-center justify-center text-center">
                        <span class="font-bold text-[#006A63] uppercase text-[10px] tracking-wider">NOMOR ANTREAN RESMI</span>
                        <div id="modalQueueNumber" class="font-black text-5xl text-[#00B9AD] my-1">-</div>
                        <div id="modalCategoryBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-white text-[#006A63] shadow-sm border border-[#00B9AD]">-</div>
                        <div id="modalCreatedAt" class="text-[10px] text-[#3C4947] font-mono font-semibold mt-2">-</div>
                    </div>
                </div>

                <!-- 13 Parameter Pemeriksaan -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-xs text-[#0F1E1D]">Data Pemeriksaan Klinis (13 Parameter Input)</span>
                        <span class="text-[11px] font-bold text-[#006A63] bg-[#E6F7F4] border border-[#00B9AD]/30 px-2.5 py-0.5 rounded-full">13 Data Tervalidasi</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5 text-xs">
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">1. age</span><strong id="m_age" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">2. sex</span><strong id="m_sex" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">3. cp</span><strong id="m_cp" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">4. trestbps</span><strong id="m_trestbps" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">5. chol</span><strong id="m_chol" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">6. fbs</span><strong id="m_fbs" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">7. restecg</span><strong id="m_restecg" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">8. thalach</span><strong id="m_thalach" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">9. exang</span><strong id="m_exang" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">10. oldpeak</span><strong id="m_oldpeak" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">11. slope</span><strong id="m_slope" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center"><span class="text-[10px] text-[#006A63] block font-bold font-mono">12. ca</span><strong id="m_ca" class="text-[#0F1E1D] font-bold">-</strong></div>
                        <div class="p-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center col-span-2"><span class="text-[10px] text-[#006A63] block font-bold font-mono">13. thal</span><strong id="m_thal" class="text-[#0F1E1D] font-bold">-</strong></div>
                    </div>
                </div>

                <!-- Catatan Ringkas Evaluasi Simulasi pada Modal Detail -->
                <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#E6F7F4]/70 border border-[#E8ECEB] text-xs text-[#006A63] font-medium">
                    <svg class="w-4 h-4 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Kategori antrean yang tercatat adalah hasil evaluasi simulasi, bukan diagnosis medis.</span>
                </div>
            </div>

            <!-- Footer Modal (Sticky) -->
            <div class="px-4 sm:px-6 py-4 bg-[#F8FAFA] border-t border-[#E8ECEB] flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-2.5 shrink-0">
                <button type="button" onclick="closeDetailModal()" class="px-5 py-2.5 rounded-xl border border-[#E8ECEB] text-[#3C4947] font-bold text-xs hover:bg-white transition bg-white btn-hover-lift text-center">
                    Tutup
                </button>
                <a id="modalPrintBtn" href="#" target="_blank" data-no-loader class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition btn-hover-lift">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Tiket Antrean</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDetailModal(queue) {
        document.getElementById('detailModal').classList.remove('hidden');

        const exam = queue.examination || {};
        const patient = exam.patient || {};
        const nurse = exam.user || {};

        const examIdPadded = String(queue.examination_id || 0).padStart(6, '0');
        document.getElementById('modalExamCodeBadge').innerText = `PRS-${examIdPadded}`;
        document.getElementById('modalPatientName').innerText = patient.display_name || '-';
        document.getElementById('modalPatientNik').innerText = patient.masked_nik || '-';
        document.getElementById('modalPatientCode').innerText = patient.patient_code || '-';
        document.getElementById('modalNurseName').innerText = nurse.name || 'Perawat';

        document.getElementById('modalQueueNumber').innerText = queue.queue_number || '-';
        const isHigh = (queue.queue_category === 'A');
        document.getElementById('modalQueueNumber').className = isHigh ? 'font-black text-5xl text-[#EA580C] my-1 font-mono' : 'font-black text-5xl text-[#059669] my-1 font-mono';
        const badge = document.getElementById('modalCategoryBadge');
        if (isHigh) {
            badge.innerHTML = '<span style="width: 8px; height: 8px; border-radius: 50%; background-color: #EA580C; display: inline-block; flex-shrink: 0; margin-right: 6px;"></span>Prioritas (A)';
            badge.setAttribute('style', 'display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; background-color: #FFEDD5; color: #9A3412; border: 1px solid #FB923C; border-radius: 9999px; line-height: 1; padding: 6px 14px; font-size: 12px; font-weight: 600;');
        } else {
            badge.innerHTML = '<span style="width: 8px; height: 8px; border-radius: 50%; background-color: #059669; display: inline-block; flex-shrink: 0; margin-right: 6px;"></span>Reguler (B)';
            badge.setAttribute('style', 'display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; background-color: #ECFDF5; color: #065F46; border: 1px solid #34D399; border-radius: 9999px; line-height: 1; padding: 6px 14px; font-size: 12px; font-weight: 600;');
        }

        document.getElementById('modalCreatedAt').innerText = `Dibuat: ${new Date(queue.created_at).toLocaleString('id-ID')} WIB`;

        // Update tombol cetak di modal
        const printUrl = `{{ url('/perawat/antrean/hasil') }}/${queue.id}`;
        document.getElementById('modalPrintBtn').setAttribute('href', printUrl);

        // 13 parameters (konsisten dengan standar UCI Cleveland & Patient::clinical_profile)
        const cpMap = {0: '0 (Typical angina)', 1: '1 (Typical angina)', 2: '2 (Atypical angina)', 3: '3 (Non-anginal pain)', 4: '4 (Asymptomatic)'};
        const restecgMap = {0: '0 (Normal)', 1: '1 (ST-T wave abn.)', 2: '2 (LVH probable)'};
        const slopeMap = {0: '0 (Upsloping)', 1: '1 (Upsloping)', 2: '2 (Flat)', 3: '3 (Downsloping)'};
        const thalMap = {1: '1 (Fixed defect)', 2: '2 (Normal)', 3: '3 (Normal)', 6: '6 (Fixed defect)', 7: '7 (Reversible defect)'};

        document.getElementById('m_age').innerText = exam.age ? `${exam.age} th` : '-';
        document.getElementById('m_sex').innerText = exam.sex == 1 ? '1 (Laki-laki)' : '0 (Perempuan)';
        document.getElementById('m_cp').innerText = cpMap[exam.cp] ?? exam.cp ?? '-';
        document.getElementById('m_trestbps').innerText = exam.trestbps ? `${exam.trestbps} mmHg` : '-';
        document.getElementById('m_chol').innerText = exam.chol ? `${exam.chol} mg/dL` : '-';
        document.getElementById('m_fbs').innerText = exam.fbs == 1 ? '1 (> 120 mg/dL)' : '0 (< 120 mg/dL)';
        document.getElementById('m_restecg').innerText = restecgMap[exam.restecg] ?? exam.restecg ?? '-';
        document.getElementById('m_thalach').innerText = exam.thalach ? `${exam.thalach} bpm` : '-';
        document.getElementById('m_exang').innerText = exam.exang == 1 ? '1 (Ya)' : '0 (Tidak)';
        document.getElementById('m_oldpeak').innerText = exam.oldpeak !== undefined && exam.oldpeak !== null ? `${exam.oldpeak} mm` : '-';
        document.getElementById('m_slope').innerText = slopeMap[exam.slope] ?? exam.slope ?? '-';
        document.getElementById('m_ca').innerText = exam.ca !== undefined && exam.ca !== null ? `${exam.ca} pembuluh` : '-';
        document.getElementById('m_thal').innerText = thalMap[exam.thal] ?? exam.thal ?? '-';
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterInput = document.getElementById('nurseTableFilter');
        const tableBody = document.getElementById('nurseTableBody');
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
