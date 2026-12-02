@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    <!-- Header Dashboard & Tanggal Operasional -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Dashboard Admin</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Pantau aktivitas pengelolaan antrean dan akun perawat di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] text-xs font-bold text-[#0F1E1D]">
                <svg class="w-4 h-4 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- 4 Card Statistik Agregat Data -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- 1. Perawat Aktif (Hijau Sukses) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#15803D] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#166534] tracking-wider uppercase">PERAWAT AKTIF</span>
                    <div class="text-3xl font-extrabold text-[#14532D] mt-2">{{ $totalPerawatAktif }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#166534] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#15803D]"></span>
                <span>Akun berhak login & input</span>
            </div>
        </div>

        <!-- 2. Antrean Diproses Hari Ini (Netral Primer) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#00B9AD] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#2D3B39] tracking-wider uppercase">ANTREAN HARI INI</span>
                    <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalAntreanHariIni }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#006A63] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#00B9AD]"></span>
                <span>Hari ini (total keseluruhan: {{ $totalKeseluruhanAntrean }})</span>
            </div>
        </div>

        <!-- 3. Nomor Antrean Dibuat (Biru Klinis) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#0284C7] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#0369A1] tracking-wider uppercase">NOMOR DITERBITKAN</span>
                    <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalNomorAntrean }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#0369A1] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                <span>Total tiket antrean aktif</span>
            </div>
        </div>

        <!-- 4. Pasien Simulasi Tersedia (Biru Klinis) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#0284C7] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold text-[#0369A1] tracking-wider uppercase">PASIEN SIMULASI TERSEDIA</span>
                    <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalPasienUji }}</div>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E0F2FE] text-[#0369A1] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1.5 text-xs text-[#0369A1] font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                <span>Data simulasi dari UCI Cleveland</span>
            </div>
        </div>
    </div>

    <!-- Area Akses Cepat Operasional -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center font-bold flex-shrink-0">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-sm text-[#0F1E1D]">Akses Cepat Operasional</h2>
                <p class="text-xs text-[#3C4947] font-medium">Pintasan navigasi untuk mengelola sistem antrean Poli Jantung</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-wrap w-full lg:w-auto">
            <a href="{{ route('admin.perawat.index') }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Kelola Akun Perawat</span>
            </a>
            <a href="{{ route('admin.antrean.riwayat') }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-[#E8ECEB] hover:border-[#00B9AD] text-[#006A63] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#006A63] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Riwayat Antrean Global</span>
            </a>
            <a href="{{ route('admin.statistik') }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-[#E8ECEB] hover:border-[#00B9AD] text-[#006A63] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 text-[#006A63] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                <span>Statistik & Analitik</span>
            </a>
        </div>
    </div>

    <!-- Grid Visualisasi Data (Bar Chart & Distribusi Kategori) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Bar Chart Antrean Mingguan (Dinamis dari Database) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <div>
                        <h3 class="font-bold text-base text-[#0F1E1D]">Jumlah Antrean yang Diproses</h3>
                        <p class="text-xs text-[#3C4947] font-medium">Aktivitas penapisan berdasarkan periode 7 hari terakhir</p>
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

            <div class="mt-4 flex items-center justify-between text-xs text-[#3C4947] font-semibold">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
                    <span>Monitoring performa layanan antrean</span>
                </div>
                <div class="bg-[#F8FAFA] px-3 py-1 rounded-lg font-bold text-[#006A63] border border-[#E8ECEB]">
                    Kapasitas Antrean: <strong>Optimal</strong>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Distribusi Kategori Antrean Dinamis -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm flex flex-col justify-between card-interactive">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Distribusi Kategori Antrean</h3>
                <p class="text-xs text-[#3C4947] font-medium">Perbandingan prioritas antrean terdaftar</p>

                <!-- Ilustrasi Donut Chart Dinamis -->
                <div class="py-5 flex items-center justify-center">
                    <div class="relative w-36 h-36 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <!-- Background Track -->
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
                            <span class="text-[10px] text-[#2D3B39] font-bold">antrean</span>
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

    <!-- Tabel Aktivitas Sistem Terbaru (Audit Logs Real-Time) -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E8ECEB] bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-base text-[#0F1E1D]">Tabel Aktivitas Sistem Terbaru</h3>
                <p class="text-xs text-[#2D3B39] font-medium">Pencatatan riwayat operasional real-time dari tabel audit_logs</p>
            </div>
            <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 text-xs text-[#166534] bg-[#DCFCE7] border border-[#86EFAC] px-3 py-1">
                <span class="w-2 h-2 rounded-full bg-[#15803D] animate-pulse"></span>
                <span>Live Audit Trail</span>
            </span>
        </div>

        @if($aktivitasTerbaru->isEmpty())
            <div class="p-10 text-center text-xs text-[#2D3B39] font-bold">
                Belum ada aktivitas tercatat di dalam audit log sistem.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#E8ECEB] text-[#2D3B39] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Aksi / Aktivitas</th>
                            <th class="py-3 px-4">Deskripsi Aktivitas</th>
                            <th class="py-3 px-4">Dilakukan Oleh</th>
                            <th class="py-3 px-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                        @foreach($aktivitasTerbaru as $log)
                            @php
                                $meta = is_array($log->metadata) ? $log->metadata : json_decode($log->metadata ?? '[]', true);
                                $desc = $meta['description'] ?? $log->action;
                                $ip = $meta['ip_address'] ?? null;
                            @endphp
                            <tr class="hover:bg-[#F8FAFA] transition duration-150">
                                <td class="py-3.5 px-4 text-[#2D3B39] font-mono text-[11px] font-semibold" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $log->created_at->translatedFormat('d M, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-[#006A63]" style="white-space: nowrap; vertical-align: middle;">
                                    {{ $log->action }}
                                </td>
                                <td class="py-3.5 px-4 text-[#0F1E1D]" style="vertical-align: middle;">
                                    <div class="font-semibold">{{ $desc }}</div>
                                    @if($ip)
                                        <div class="font-mono text-[10px] text-[#2D3B39]">IP: {{ $ip }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4" style="white-space: nowrap; vertical-align: middle;">
                                    <div class="font-bold text-[#0F1E1D]" style="white-space: nowrap;">{{ $log->user?->name ?? 'Sistem Otomatis' }}</div>
                                    <div class="mt-0.5">
                                        @php $logRole = $log->user?->role ?? 'system'; @endphp
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2 py-0.5 text-[10px] capitalize {{ $logRole === 'admin' ? 'bg-[#EDE9FE] border border-[#C4B5FD] text-[#5B21B6]' : ($logRole === 'perawat' ? 'bg-[#E0F2FE] border border-[#7DD3FC] text-[#075985]' : 'bg-[#F8FAFA] border border-[#E8ECEB] text-[#2D3B39]') }}">
                                            {{ $logRole }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-right" style="white-space: nowrap; vertical-align: middle;">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1 text-[11px] text-[#166534] bg-[#DCFCE7] border border-[#86EFAC] px-2.5 py-0.5">
                                        ● Berhasil
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar Audit Log -->
            <div class="px-4 py-3.5 border-t border-[#E8ECEB] bg-white">
                {{ $aktivitasTerbaru->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
