@extends('layouts.app')

@section('title', 'Dashboard Perawat')

@section('content')
<div class="space-y-6">
    <!-- Header Dashboard & Welcome Banner -->
    <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center whitespace-nowrap gap-2 px-3 py-1 rounded-full bg-[#DCFCE7] border border-[#86EFAC] text-[#166534] text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-[#15803D] animate-pulse"></span>
                <span>Layanan Perawat Aktif</span>
            </div>
            <h1 class="text-2xl font-bold tracking-[-0.6px] text-[#0F1E1D]">
                Selamat datang, {{ auth()->user()->name }}!
            </h1>
            <p class="text-[13px] sm:text-sm text-[#2D3B39] font-normal mt-1">
                Pantau aktivitas pengelolaan antrean dan pemeriksaan pasien di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#F8FAFA] border border-[#E8ECEB] text-xs font-semibold text-[#2D3B39] font-mono">
                <svg class="w-4 h-4 text-[#006A63] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- 4 Card Statistik Utama Dinamis dari Database -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Antrean Diproses Hari Ini (Netral Primer) -->
        <div class="bg-white rounded-xl border border-[#E8ECEB] border-l-4 border-[#00B9AD] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold text-[#2D3B39] tracking-[0.55px] uppercase">ANTREAN DIPROSES HARI INI</span>
                    <div class="text-[30px] font-bold tracking-[-0.64px] text-[#0F1E1D] mt-2">{{ $antreanHariIni }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#006A63] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#00B9AD]"></span>
                <span>Hari ini Anda (sistem hari ini: {{ $totalAntreanHariIniSistem }})</span>
            </div>
        </div>

        <!-- Card 2: Prioritas Hari Ini (Oranye / Amber Tegas) -->
        <div class="bg-white rounded-xl border border-[#E8ECEB] border-l-4 border-[#EA580C] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold text-[#C2410C] tracking-[0.55px] uppercase">PRIORITAS HARI INI</span>
                    <div class="text-[30px] font-bold tracking-[-0.64px] text-[#9A3412] mt-2">{{ $antreanPrioritasHariIni }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#FFEDD5] text-[#C2410C] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#C2410C] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#EA580C]"></span>
                <span>Kategori A hari ini (total Anda: {{ $totalPrioritasSaya }})</span>
            </div>
        </div>

        <!-- Card 3: Total Pasien Simulasi Tersedia (Biru Klinis) -->
        <div class="bg-white rounded-xl border border-[#E8ECEB] border-l-4 border-[#0284C7] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold text-[#0369A1] tracking-[0.55px] uppercase">TOTAL PASIEN SIMULASI TERSEDIA</span>
                    <div class="text-[30px] font-bold tracking-[-0.64px] text-[#0F1E1D] mt-2">{{ $totalPasienUji }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#0369A1] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                <span>Data simulasi dari UCI Cleveland</span>
            </div>
        </div>

        <!-- Card 4: Total Kontribusi Saya (Hijau Sukses) -->
        <div class="bg-white rounded-xl border border-[#E8ECEB] border-l-4 border-[#15803D] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold text-[#166534] tracking-[0.55px] uppercase">TOTAL KONTRIBUSI SAYA</span>
                    <div class="text-[30px] font-bold tracking-[-0.64px] text-[#14532D] mt-2">{{ $totalAntreanSaya }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#166534] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#15803D]"></span>
                <span>Akumulasi Anda (dari {{ $totalSemuaAntreanSistem }} total sistem)</span>
            </div>
        </div>
    </div>

    <!-- Card Aksi Utama: Mulai Proses Antrean Baru -->
    <div class="rounded-xl bg-white border border-[#E8ECEB] border-l-4 border-l-[#00B9AD] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] flex flex-col md:flex-row items-center justify-between gap-6 card-interactive">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-1.5 text-[#006A63] font-bold text-[11px] uppercase tracking-[0.55px]">
                <svg class="w-4 h-4 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>AKSES CEPAT POLI JANTUNG</span>
            </div>
            <h2 class="font-bold text-lg text-[#0F1E1D]">Mulai Proses Antrean Pasien</h2>
            <p class="text-[13px] text-[#3C4947] font-normal max-w-2xl leading-relaxed">
                Cari NIK pasien atau daftarkan pasien baru untuk memuat data rekam medis dan mendapatkan nomor antrean prioritas atau reguler.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
            <a href="{{ route('perawat.antrean.proses') }}"
               class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Proses Antrean Baru</span>
            </a>
            <a href="{{ route('perawat.antrean.riwayat') }}"
               class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-white border border-[#00B9AD] hover:bg-[#E6F7F4] text-[#006A63] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Riwayat</span>
            </a>
        </div>
    </div>

    <!-- Tabel Bawah: Antrean Terakhir Diproses -->
    <div class="bg-white rounded-xl border border-[#E8ECEB] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.04)]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-[#E8ECEB]">
            <div>
                <h2 class="font-bold text-base sm:text-lg text-[#0F1E1D]">Antrean Terakhir Diproses</h2>
                <p class="text-[13px] text-[#2D3B39] font-normal">5 antrean terbaru yang telah Anda proses</p>
            </div>
            <a href="{{ route('perawat.antrean.riwayat') }}" class="text-xs font-bold text-[#006A63] hover:text-[#00B9AD] hover:underline flex items-center gap-1">
                <span>Lihat Semua Riwayat</span>
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        @if($antreanTerakhir->isEmpty())
            <!-- Empty State -->
            <div class="py-12 px-4 text-center flex flex-col items-center justify-center border border-dashed border-[#CBD5D3] rounded-xl bg-[#F8FAFA]">
                <div class="w-12 h-12 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="font-bold text-sm text-[#0F1E1D]">Belum Ada Riwayat Antrean</h3>
                <p class="text-[13px] text-[#2D3B39] font-normal mt-1 max-w-sm">
                    Anda belum memiliki rekaman antrean pasien. Silakan mulai proses antrean pasien pertama Anda.
                </p>
                <a href="{{ route('perawat.antrean.proses') }}"
                   class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Mulai Proses Antrean</span>
                </a>
            </div>
        @else
            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E8ECEB] text-[#2D3B39] uppercase font-bold tracking-[0.55px] text-[11px] bg-[#E6F7F4]">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">ID Pasien</th>
                            <th class="py-3 px-4">NIK Pasien</th>
                            <th class="py-3 px-4">Kategori Antrean</th>
                            <th class="py-3 px-4">Nomor Antrean</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                        @foreach($antreanTerakhir as $antrean)
                            @php
                                $patient = $antrean->examination?->patient;
                                $category = $antrean->queue_category;
                            @endphp
                            <tr class="bg-white hover:bg-[#F8FAFA] transition duration-150">
                                <td class="py-3.5 px-4 text-[#2D3B39] font-mono font-semibold" style="white-space: nowrap; vertical-align: middle;">
                                    {{ ($antrean->generated_at ?? $antrean->created_at)->translatedFormat('d M, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $patient?->patient_code ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-semibold text-[#0F1E1D]" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $patient?->masked_nik ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    @if($category === 'A')
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-3 py-1 text-xs bg-[#FFEDD5] text-[#9A3412] border border-[#FB923C]">
                                            <span class="w-2 h-2 rounded-full bg-[#EA580C] flex-shrink-0"></span>
                                            Prioritas (A)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-3 py-1 text-xs bg-[#ECFDF5] text-[#065F46] border border-[#34D399]">
                                            <span class="w-2 h-2 rounded-full bg-[#059669] flex-shrink-0"></span>
                                            Reguler (B)
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-sm {{ $category === 'A' ? 'text-[#9A3412]' : 'text-[#065F46]' }}" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $antrean->queue_number }}
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 text-[11px] text-[#166534] bg-[#DCFCE7] border border-[#86EFAC] px-2.5 py-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#15803D] flex-shrink-0"></span>
                                        Diterbitkan
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right" style="white-space: nowrap; vertical-align: middle;">
                                    <a href="{{ route('perawat.antrean.hasil', $antrean->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#00B9AD] text-[#006A63] hover:bg-[#E6F7F4] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift"
                                       style="white-space: nowrap;">
                                        <svg class="w-3.5 h-3.5 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span style="white-space: nowrap;">Tiket</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
