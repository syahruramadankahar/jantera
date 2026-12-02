<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Statistik Antrean - JANTERA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0F1E1D;
            background-color: #ECFDFA;
        }
        h1, h2, h3, .font-poppins {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @media print {
            body {
                background: white;
                margin: 0;
                padding: 10mm;
            }
            .no-print {
                display: none !important;
            }
            .print-border {
                border-color: #000 !important;
            }
        }
    </style>
</head>
<body class="p-4 sm:p-8">
    <div class="max-w-4xl mx-auto bg-white border border-[#E8ECEB] p-8 rounded-2xl shadow-sm print:border-none print:shadow-none print:p-0">
        
        <!-- Bar Aksi Atas (Hanya tampil di layar) -->
        <div class="no-print flex items-center justify-between pb-6 mb-6 border-b border-[#E8ECEB]">
            <a href="{{ route('admin.statistik') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#006A63] hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Aplikasi
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan Resmi
            </button>
        </div>

        <!-- Kop Surat Rumah Sakit Resmi -->
        <div class="flex items-center justify-between pb-5 border-b-2 border-[#0F1E1D]">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-[#00B9AD] text-white flex items-center justify-center font-bold font-poppins text-xl">
                    J
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-[#0F1E1D] uppercase">RUMAH SAKIT JANTERA</h1>
                    <div class="text-xs font-semibold text-[#3C4947]">Instalasi Rawat Jalan Poli Jantung & Pembuluh Darah</div>
                    <div class="text-[11px] text-[#3C4947]">Jl. Kesehatan No. 10, Kota Bandung • Telp: (022) 720-1234</div>
                </div>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold text-[#0F1E1D]">DOKUMEN OPERASIONAL</div>
                <div class="font-mono text-[11px] text-[#006A63] font-bold">DOC/JNT-STAT/{{ date('Ymd') }}</div>
                <div class="text-[10px] text-[#3C4947] mt-1">{{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</div>
            </div>
        </div>

        <!-- Judul Laporan -->
        <div class="py-6 text-center">
            <h2 class="text-lg font-bold font-poppins text-[#0F1E1D] uppercase tracking-wide">
                LAPORAN RINGKASAN OPERASIONAL & STATISTIK ANTREAN POLI JANTUNG
            </h2>
            <p class="text-xs text-[#3C4947] font-medium mt-1">
                Laporan data antrean pasien dan aktivitas perawat di Poli Jantung
            </p>
        </div>

        <!-- Ringkasan Statistik 4 Kolom -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-4">
            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-center">
                <span class="text-[10px] font-bold text-[#3C4947] uppercase block tracking-wider">TOTAL NOMOR TERBIT</span>
                <span class="text-2xl font-bold text-[#0F1E1D] font-poppins">{{ $totalNomorAntrean }}</span>
                <span class="text-[10px] text-[#3C4947] block mt-0.5 font-medium">Tiket antrean</span>
            </div>
            <div class="p-3.5 bg-[#FFEDD5] border border-[#FB923C] rounded-xl text-center">
                <span class="text-[10px] font-bold text-[#C2410C] uppercase block tracking-wider">PRIORITAS (A)</span>
                <span class="text-2xl font-bold text-[#9A3412] font-poppins">{{ $antreanPrioritasTinggi }}</span>
                <span class="text-[10px] text-[#9A3412] block mt-0.5 font-bold">{{ $persenPrioritasTinggi }}% dari total</span>
            </div>
            <div class="p-3.5 bg-[#ECFDF5] border border-[#34D399] rounded-xl text-center">
                <span class="text-[10px] font-bold text-[#065F46] uppercase block tracking-wider">REGULER (B)</span>
                <span class="text-2xl font-bold text-[#065F46] font-poppins">{{ $antreanReguler }}</span>
                <span class="text-[10px] text-[#065F46] block mt-0.5 font-bold">{{ $persenReguler }}% dari total</span>
            </div>
            <div class="p-3.5 bg-[#DCFCE7] border border-[#86EFAC] rounded-xl text-center">
                <span class="text-[10px] font-bold text-[#166534] uppercase block tracking-wider">ANTREAN HARI INI</span>
                <span class="text-2xl font-bold text-[#14532D] font-poppins">{{ $totalAntreanHariIni }}</span>
                <span class="text-[10px] text-[#2D3B39] block mt-0.5 font-bold">{{ $totalPerawatAktif }} perawat aktif</span>
            </div>
        </div>

        <!-- Tabel 1: Kontribusi Perawat -->
        <div class="mt-6">
            <h3 class="text-xs font-bold text-[#0F1E1D] uppercase tracking-wider mb-2">1. Kontribusi Perawat Layanan Antrean Poli Jantung</h3>
            <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border border-[#B8D8D4]">
                <thead>
                    <tr class="bg-[#F8FAFA] border-b border-[#B8D8D4] text-[#1E3A37] font-bold uppercase text-[10px]">
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Nama Perawat</th>
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Email Terdaftar</th>
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Status Akun</th>
                        <th class="py-2 px-3 text-right">Volume Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#B8D8D4] font-medium text-[#0F1E1D]">
                    @foreach($perawatStats as $perawat)
                        <tr>
                            <td class="py-2 px-3 border-r border-[#B8D8D4] font-bold">{{ $perawat->name }}</td>
                            <td class="py-2 px-3 border-r border-[#B8D8D4] font-mono">{{ $perawat->email }}</td>
                            <td class="py-2 px-3 border-r border-[#B8D8D4]">
                                <span class="font-bold {{ $perawat->is_active ? 'text-emerald-700' : 'text-amber-800' }}">
                                    {{ $perawat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-2 px-3 text-right font-bold text-[#006A63]">{{ $perawat->examinations_count }} pasien</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>

        <!-- Tabel 2: Riwayat 15 Antrean Terakhir -->
        <div class="mt-6">
            <h3 class="text-xs font-bold text-[#0F1E1D] uppercase tracking-wider mb-2">2. Riwayat Penapisan Antrean Terbaru</h3>
            <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border border-[#B8D8D4]">
                <thead>
                    <tr class="bg-[#F8FAFA] border-b border-[#B8D8D4] text-[#1E3A37] font-bold uppercase text-[10px]">
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">No. Antrean</th>
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Pasien & NIK</th>
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Kategori</th>
                        <th class="py-2 px-3 border-r border-[#B8D8D4]">Petugas Perawat</th>
                        <th class="py-2 px-3 text-right">Tanggal & Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#B8D8D4] font-medium text-[#0F1E1D]">
                    @foreach($recentQueues as $q)
                        @php
                            $isHigh = ($q->queue_category === 'A');
                            $exam = $q->examination;
                        @endphp
                        <tr>
                            <td class="py-2 px-3 border-r border-[#B8D8D4] font-mono font-bold {{ $isHigh ? 'text-[#DC2626]' : 'text-[#0284C7]' }}">{{ $q->queue_number }}</td>
                            <td class="py-2 px-3 border-r border-[#B8D8D4]">
                                <span class="font-bold">{{ $exam?->patient?->display_name ?? '-' }}</span>
                                <span class="font-mono text-[10px] text-[#1E3A37]">({{ $exam?->patient?->masked_nik ?? '-' }})</span>
                            </td>
                            <td class="py-2 px-3 border-r border-[#B8D8D4]">
                                <span class="font-bold {{ $isHigh ? 'text-[#DC2626]' : 'text-[#0284C7]' }}">
                                    {{ $isHigh ? 'Prioritas (A)' : 'Reguler (B)' }}
                                </span>
                            </td>
                            <td class="py-2 px-3 border-r border-[#B8D8D4]">{{ $exam?->user?->name ?? 'Perawat' }}</td>
                            <td class="py-2 px-3 text-right text-[11px] font-semibold text-[#1E3A37]">
                                {{ ($q->generated_at ?? $q->created_at)->format('d/m/Y H:i') }} WIB
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>

        <!-- Disclaimer & Tanda Tangan Pengesahan -->
        <div class="mt-8 pt-4 border-t border-[#B8D8D4] grid grid-cols-2 gap-8 text-xs">
            <div>
                <div class="p-3 bg-[#F8FAFA] border border-[#B8D8D4] rounded-xl text-[10px] text-[#1E3A37] leading-relaxed">
                    <strong>Catatan Batasan Sistem:</strong><br>
                    Data di atas dicatat secara otomatis oleh sistem evaluasi risiko antrean JANTERA. Penetapan kategori antrean digunakan untuk mengatur urutan prioritas di Poli Jantung dan bukan merupakan diagnosis dokter.
                </div>
            </div>
            <div class="text-center flex flex-col justify-between">
                <div class="text-xs text-[#1E3A37]">
                    Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    <strong>Administrator Sistem JANTERA</strong>
                </div>
                <div class="pt-12">
                    <div class="font-bold text-[#0F1E1D] underline">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="text-[10px] text-[#1E3A37]">NIP: ADM-2026-{{ str_pad(auth()->id() ?? 1, 3, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>

