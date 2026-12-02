@extends('layouts.app')

@section('title', 'Statistik & Analitik Antrean')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Statistik & Analitik Antrean</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Laporan komprehensif distribusi prioritas pasien, volume antrean, dan aktivitas perawat di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('admin.antrean.riwayat') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-[#E8ECEB] hover:border-[#00B9AD] text-[#006A63] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Buka Riwayat Lengkap</span>
            </a>
            <a href="{{ route('admin.statistik.cetak') }}"
               target="_blank"
               data-no-loader
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Ringkasan</span>
            </a>
        </div>
    </div>

    <!-- 4 Card Statistik Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total Nomor Diterbitkan (Biru Klinis) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#0284C7] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#0369A1] tracking-wider uppercase">TOTAL NOMOR DITERBITKAN</span>
                    <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalNomorAntrean }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#0369A1] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                <span>Akumulasi keseluruhan nomor</span>
            </div>
        </div>

        <!-- Card 2: Prioritas (A) (Oranye / Amber Tegas) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#EA580C] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#C2410C] tracking-wider uppercase">PRIORITAS (A)</span>
                    <div class="text-3xl font-extrabold text-[#9A3412] mt-2">{{ $antreanPrioritasTinggi }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FFEDD5] text-[#C2410C] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs text-[#0F1E1D] font-bold">
                <span class="text-[#2D3B39]">Porsi dari total:</span>
                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[#9A3412] bg-[#FFEDD5] border border-[#FB923C]">{{ $persenPrioritasTinggi }}%</span>
            </div>
        </div>

        <!-- Card 3: Reguler (B) (Hijau Sukses) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#15803D] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#166534] tracking-wider uppercase">REGULER (B)</span>
                    <div class="text-3xl font-extrabold text-[#14532D] mt-2">{{ $antreanReguler }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs text-[#0F1E1D] font-bold">
                <span class="text-[#2D3B39]">Porsi dari total:</span>
                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-0.5 text-[#065F46] bg-[#ECFDF5] border border-[#34D399]">{{ $persenReguler }}%</span>
            </div>
        </div>

        <!-- Card 4: Diproses Hari Ini (Netral Primer) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#00B9AD] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#2D3B39] tracking-wider uppercase">DIPROSES HARI INI</span>
                    <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalAntreanHariIni }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#006A63] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#00B9AD]"></span>
                <span>{{ $totalPerawatAktif }} perawat aktif • Total: {{ $totalKeseluruhanAntrean }}</span>
            </div>
        </div>
    </div>

    <!-- Visualisasi Grafik & Donut Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Tren Pemrosesan Antrean Mingguan (Dinamis dari Database) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <div>
                        <h3 class="font-bold text-base text-[#0F1E1D]">Tren Volume Antrean Harian</h3>
                        <p class="text-xs text-[#3C4947] font-medium">Aktivitas penerbitan nomor antrean di Poli Jantung</p>
                    </div>
                    <span class="self-start sm:self-auto px-3 py-1 rounded-lg bg-[#E6F7F4] text-[#006A63] font-bold text-xs border border-[#00B9AD]/30">7 Hari Terakhir</span>
                </div>

                <!-- Visual Bar Chart Dinamis -->
                <div class="h-48 pt-8 flex items-end justify-between gap-2 sm:gap-4 px-2 sm:px-6 border-b border-[#E8ECEB]">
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
                    <span>Monitoring beban antrean di Poli Jantung</span>
                </div>
                <div class="bg-[#F8FAFA] px-3 py-1 rounded-lg font-bold text-[#006A63] border border-[#E8ECEB]">
                    Kapasitas Server: <strong>Optimal</strong>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Donut Chart Proporsi Kategori Antrean Dinamis -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Proporsi Kategori Antrean</h3>
                <p class="text-xs text-[#3C4947] font-medium">Perbandingan hasil kategori antrean</p>

                <!-- Donut Chart -->
                <div class="py-6 flex items-center justify-center">
                    <div class="relative w-40 h-40 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-[#E8ECEB]" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            @if($totalNomorAntrean > 0)
                                <!-- Reguler (B) Segmen -->
                                <path class="text-[#059669]" stroke-dasharray="{{ $persenReguler }}, 100" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                <!-- Prioritas (A) Segmen -->
                                <path class="text-[#EA580C]" stroke-dashoffset="-{{ $persenReguler }}" stroke-dasharray="{{ $persenPrioritasTinggi }}, 100" stroke-width="4.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-extrabold text-2xl text-[#0F1E1D]">{{ $totalNomorAntrean }}</span>
                            <span class="text-[10px] text-[#2D3B39] font-bold">Total Antrean</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-3 text-xs border-t border-[#E8ECEB] pt-4">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#FFEDD5] border border-[#FB923C]" style="white-space: nowrap;">
                    <div class="flex items-center gap-2" style="white-space: nowrap;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #EA580C; display: inline-block; flex-shrink: 0;"></span>
                        <span class="text-[#9A3412] font-bold" style="white-space: nowrap;">Prioritas (Kat. A)</span>
                    </div>
                    <div class="text-right" style="white-space: nowrap;">
                        <span class="font-extrabold text-[#9A3412]">{{ $antreanPrioritasTinggi }}</span>
                        <span class="text-[#9A3412] font-semibold ml-1">({{ $persenPrioritasTinggi }}%)</span>
                    </div>
                </div>
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#ECFDF5] border border-[#34D399]" style="white-space: nowrap;">
                    <div class="flex items-center gap-2" style="white-space: nowrap;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #059669; display: inline-block; flex-shrink: 0;"></span>
                        <span class="text-[#065F46] font-bold" style="white-space: nowrap;">Reguler (Kat. B)</span>
                    </div>
                    <div class="text-right" style="white-space: nowrap;">
                        <span class="font-extrabold text-[#065F46]">{{ $antreanReguler }}</span>
                        <span class="text-[#065F46] font-semibold ml-1">({{ $persenReguler }}%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Stasiun / Loket Perawat -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E8ECEB] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Aktivitas Pemrosesan Stasiun Perawat</h3>
                <p class="text-xs text-[#3C4947] font-medium">Distribusi antrean yang diproses oleh masing-masing perawat</p>
            </div>
            <a href="{{ route('admin.perawat.index') }}"
               class="inline-flex items-center gap-1.5 text-xs text-[#006A63] hover:text-[#00B9AD] font-bold">
                <span>Kelola Akun Perawat</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                        <th class="py-3.5 px-5">Nama Petugas Perawat</th>
                        <th class="py-3.5 px-5">Email Terdaftar</th>
                        <th class="py-3.5 px-5 text-center">Status Akun</th>
                        <th class="py-3.5 px-5 text-center">Total Pasien Diproses</th>
                        <th class="py-3.5 px-5 text-right">Persentase Kontribusi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                    @forelse($perawatStats as $perawat)
                        @php
                            $kontribusi = $totalNomorAntrean > 0 ? round(($perawat->examinations_count / $totalNomorAntrean) * 100) : 0;
                        @endphp
                        <tr class="hover:bg-[#F8FAFA] transition duration-150">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-[#E6F7F4] text-[#006A63] font-bold flex items-center justify-center text-xs border border-[#00B9AD]/30">
                                        {{ strtoupper(substr($perawat->name, 0, 2)) }}
                                    </div>
                                    <div class="font-bold text-[#0F1E1D]">{{ $perawat->name }}</div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 font-mono text-[#0F1E1D] font-semibold">
                                {{ $perawat->email }}
                            </td>
                            <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                @if($perawat->is_active)
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-2.5 py-1 text-xs bg-[#DCFCE7] text-[#166534] border border-[#86EFAC]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-2.5 py-1 text-xs bg-[#FEE2E2] text-[#991B1B] border border-[#FCA5A5]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-center font-bold text-[#0F1E1D]">
                                {{ $perawat->examinations_count }} pasien
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <div class="w-24 bg-[#E8ECEB] rounded-full h-2.5 overflow-hidden">
                                        <div class="bg-[#00B9AD] h-2.5 rounded-full" style="width: {{ min(100, $kontribusi) }}%"></div>
                                    </div>
                                    <span class="font-bold text-[#006A63] w-12 text-right">{{ $kontribusi }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-xs text-[#3C4947] font-semibold">
                                Belum ada data perawat yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
