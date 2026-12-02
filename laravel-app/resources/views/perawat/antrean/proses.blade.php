@extends('layouts.app')

@section('title', 'Cari & Proses Antrean')

@section('content')
<div class="space-y-6">

    <!-- Komponen Peringatan Klinis Permanen -->
    @include('components.system-disclaimer-alert')

    <!-- Header Halaman & Status Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Cari & Proses Antrean</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium">
                Cari NIK pasien atau daftarkan pasien baru (simulasi) untuk menentukan urutan prioritas antrean di Poli Jantung.
            </p>
        </div>
        <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E8ECEB] text-xs font-semibold text-[#0F1E1D] shadow-sm self-start sm:self-auto">
            <span class="w-2.5 h-2.5 rounded-full bg-[#00B9AD]"></span>
            <span>Data Siap Diproses</span>
            <span class="text-[#00B9AD]">•</span>
            <span>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <!-- Banner Notifikasi Sukses Pendaftaran / Tindakan -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-[#E6F7F4] border border-[#00B9AD] flex items-start gap-3 shadow-sm">
            <div class="w-7 h-7 rounded-lg bg-[#00B9AD] text-white flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">
                ✓
            </div>
            <div class="flex-1 text-xs text-[#0F1E1D]">
                <strong class="font-bold text-sm text-[#006A63] block">Aksi Berhasil!</strong>
                <p class="mt-0.5 font-medium leading-relaxed">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- CARD PENCARIAN & AKSI UTAMA                                               -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 sm:p-6 shadow-sm space-y-4">
        <div>
            <h2 class="font-bold text-base text-[#0F1E1D]">Cari Pasien (Simulasi)</h2>
            <p class="text-xs text-[#3C4947] mt-0.5 font-medium">
                Ketikkan NIK Pasien, ID Pasien (misal: RM-0001), atau Nama Pasien untuk memuat data rekam medis.
            </p>
        </div>

        <!-- Form Pencarian Interaktif dengan Live Filter & Debounce -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2D3B39]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <input type="text"
                       id="searchInput"
                       value="{{ session('registered_patient_code', '') }}"
                       placeholder="Cari NIK atau Nama Pasien (Simulasi)..."
                       autocomplete="off"
                       class="h-11 w-full pl-10 pr-10 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-sm font-semibold text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition duration-150">
                
                <!-- Tombol Bersihkan Pencarian (X) -->
                <button type="button"
                        id="clearSearchBtn"
                        onclick="clearSearchInput()"
                        title="Bersihkan Pencarian"
                        class="{{ session('registered_patient_code') ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#3C4947] hover:text-[#BA1A1A] font-bold text-xl leading-none">
                    &times;
                </button>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                <button type="button"
                        onclick="triggerSearch()"
                        class="h-11 px-5 w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 whitespace-nowrap btn-hover-lift">
                    <svg class="w-4 h-4 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span>Cari Pasien</span>
                </button>

                <button type="button"
                        onclick="openRegisterPatientModal()"
                        class="h-11 px-5 w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#006A63] hover:bg-[#004D46] text-white text-xs font-bold shadow-sm transition duration-150 whitespace-nowrap btn-hover-lift">
                    <svg class="w-4 h-4 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Daftar Pasien Baru (Simulasi)</span>
                </button>
            </div>
        </div>

        <p class="text-[11px] text-[#3C4947] font-medium">
            * Seluruh data rekam medis menggunakan identitas simulasi akademik. Sistem mematuhi regulasi privasi data kesehatan.
        </p>

        <!-- Container Hasil Pencarian Pasien (Tabel Responsif) -->
        <div class="mt-4 border border-[#E8ECEB] rounded-xl overflow-hidden">
            <div class="bg-[#E6F7F4] px-4 py-3 border-b border-[#E8ECEB] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold text-[#006A63]">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>HASIL PENCARIAN PASIEN (SIMULASI)</span>
                </span>
                <span id="patientCountLabel" class="text-[#006A63]">Silakan masukkan kata kunci</span>
            </div>

            <div class="overflow-x-auto w-full">
                <div id="patientListContainer" class="divide-y divide-[#E8ECEB]">
                    <!-- Default Placeholder State Sebelum Dicari -->
                    <div class="p-10 text-center flex flex-col items-center justify-center">
                        <div class="w-14 h-14 rounded-2xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center mb-3 border border-[#00B9AD]/30">
                            <svg class="w-7 h-7 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </div>
                        <h3 class="font-bold text-sm text-[#0F1E1D]">Belum Ada Pencarian</h3>
                        <p class="text-xs text-[#3C4947] mt-1 max-w-md font-medium">
                            Ketikkan NIK atau nama pasien pada kolom di atas, atau klik <strong>Daftar Pasien Baru (Simulasi)</strong> untuk mendaftarkan pasien simulasi dengan 13 atribut klinis baru.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL PENDAFTARAN PASIEN BARU (SIMULASI) & INPUT 13 DATA REKAM MEDIS      -->
    <!-- ========================================================================= -->
    <div id="registerPatientModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/50 overflow-y-auto {{ ($errors->any() && !old('patient_id')) ? '' : 'hidden' }}">
        <div class="relative w-[95%] sm:w-full max-w-4xl bg-white rounded-2xl border border-[#E8ECEB] shadow-2xl flex flex-col max-h-[90vh] overflow-hidden">
            
            <!-- Modal Header (Sticky Top) -->
            <div class="px-4 sm:px-6 py-4 bg-[#E6F7F4] border-b border-[#E8ECEB] text-[#0F1E1D] flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#006A63] flex items-center justify-center font-bold flex-shrink-0 border border-[#00B9AD]/30 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-bold text-base text-[#0F1E1D]">Pendaftaran Pasien Baru (Mode Simulasi)</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#00B9AD] text-white">
                                Jalur C: Kasus C2
                            </span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium">
                            Gunakan identitas simulasi akademik. Dilarang memasukkan data identitas asli pasien.
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeRegisterPatientModal()" class="w-8 h-8 rounded-full bg-white hover:bg-[#F8FAFA] text-[#3C4947] border border-[#E8ECEB] flex items-center justify-center text-xl font-bold transition">
                    &times;
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-4 sm:p-6 overflow-y-auto flex-1 space-y-5">
                
                <!-- FITUR BANTU PENGISIAN CEPAT SIMULASI (JALUR C) -->
                <div class="p-4 rounded-xl bg-[#E6F7F4]/80 border border-[#00B9AD]/40 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div>
                        <div class="font-extrabold text-xs text-[#006A63] uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Fitur Bantu Pengisian Cepat (Simulasi Klinis):</span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium mt-0.5">
                            Pilih skenario klinis untuk mengisi 13 parameter otomatis:
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap w-full sm:w-auto justify-end">
                        <button type="button"
                                onclick="fillHighRiskDemo()"
                                class="px-3 py-1.5 rounded-lg bg-[#F57C00] hover:bg-[#E65100] text-white text-xs font-bold shadow-sm transition active:scale-[0.98]">
                            Muat Data Simulasi (Risiko Tinggi)
                        </button>
                        <button type="button"
                                onclick="fillRegularDemo()"
                                class="px-3 py-1.5 rounded-lg bg-[#006A63] hover:bg-[#004D46] text-white text-xs font-bold shadow-sm transition active:scale-[0.98]">
                            Muat Data Simulasi (Reguler)
                        </button>
                        <button type="button"
                                onclick="clearRegisterForm()"
                                class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E8ECEB] hover:bg-[#F8FAFA] text-[#3C4947] text-xs font-bold transition">
                            🗑️ Kosongkan
                        </button>
                    </div>
                </div>

                <!-- Tampilan Error Validasi Server-Side -->
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-[#FFDAD6]/40 border border-[#BA1A1A] text-xs text-[#BA1A1A] space-y-1 shadow-sm">
                        <div class="font-bold text-sm flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#BA1A1A] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Validasi Gagal: Terdapat data yang belum lengkap atau di luar rentang klinis</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 font-semibold pt-1 text-[11px]">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Pendaftaran Pasien Baru -->
                <form id="registerPatientForm" method="POST" action="{{ route('perawat.pasien.store') }}" class="no-auto-loading">
                    @csrf

                    <!-- BAGIAN A: Identitas Pasien Simulasi -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-2 border-b border-[#E8ECEB] pb-2">
                            <span class="w-6 h-6 rounded-md bg-[#00B9AD] text-white font-bold text-xs flex items-center justify-center">A</span>
                            <h3 class="font-bold text-sm text-[#0F1E1D]">Identitas Pasien Simulasi</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <!-- Nama Pasien Fiktif -->
                            <div>
                                <label for="reg_name" class="block font-bold text-[#0F1E1D] mb-1.5">
                                    Nama Pasien Simulasi <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <input type="text"
                                       id="reg_name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       placeholder="Contoh: Budi Santoso (Simulasi)"
                                       class="h-11 w-full px-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                            </div>

                            <!-- NIK Pasien (16 Digit) -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="reg_nik_masked" class="font-bold text-[#0F1E1D]">
                                        NIK Pasien (16 Digit)
                                    </label>
                                    <button type="button"
                                            onclick="generateSimulatedNik()"
                                            class="text-[10px] font-bold text-[#006A63] hover:text-[#00B9AD] hover:underline">
                                        + Buat Otomatis
                                    </button>
                                </div>
                                <input type="text"
                                       id="reg_nik_masked"
                                       name="nik_masked"
                                       value="{{ old('nik_masked') }}"
                                       placeholder="Contoh: 7371011805650099"
                                       class="h-11 w-full px-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-mono font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                                <span class="text-[10px] text-[#3C4947] font-medium mt-1 block">
                                    * Opsional. Dibuat otomatis jika dikosongkan.
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN B: 13 Data Pemeriksaan Rekam Medis -->
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center justify-between border-b border-[#E8ECEB] pb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-[#00B9AD] text-white font-bold text-xs flex items-center justify-center">B</span>
                                <h3 class="font-bold text-sm text-[#0F1E1D]">13 Data Pemeriksaan Klinis (Input Model)</h3>
                            </div>
                            <span class="text-[11px] font-bold text-[#006A63] bg-[#E6F7F4] px-2.5 py-0.5 rounded-full border border-[#00B9AD]/30">
                                13 Atribut UCI Cleveland
                            </span>
                        </div>

                        <!-- 13 Kotak Grid 3 Kolom Rapi -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                            
                            <!-- 1. Usia (age) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_age" class="font-bold text-[#0F1E1D]">1. Usia Pasien *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">age (th)</span>
                                </div>
                                <input type="number" id="reg_age" name="age" min="1" max="120" value="{{ old('age') }}" required placeholder="Contoh: 55"
                                       class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                <span class="text-[10px] text-[#3C4947] font-medium">Rentang valid: 1 – 120 tahun</span>
                            </div>

                            <!-- 2. Jenis Kelamin (sex) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_sex" class="font-bold text-[#0F1E1D]">2. Jenis Kelamin *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">sex</span>
                                </div>
                                <select id="reg_sex" name="sex" required
                                        class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('sex') === null ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                                    <option value="1" {{ old('sex') === '1' ? 'selected' : '' }}>1 - Laki-laki</option>
                                    <option value="0" {{ old('sex') === '0' ? 'selected' : '' }}>0 - Perempuan</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">1 = Laki-laki, 0 = Perempuan</span>
                            </div>

                            <!-- 3. Tipe Nyeri Dada (cp) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_cp" class="font-bold text-[#0F1E1D]" title="1: Angina Tipikal, 2: Angina Atipikal, 3: Non-Angina, 4: Asimtomatik (risiko tertinggi)">
                                        3. Tipe Nyeri Dada * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">cp (1-4)</span>
                                </div>
                                <select id="reg_cp" name="cp" required
                                        class="h-10 w-full px-2.5 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('cp') === null ? 'selected' : '' }}>Pilih Nyeri Dada</option>
                                    <option value="1" {{ old('cp') === '1' ? 'selected' : '' }}>1 - Angina Tipikal</option>
                                    <option value="2" {{ old('cp') === '2' ? 'selected' : '' }}>2 - Angina Atipikal</option>
                                    <option value="3" {{ old('cp') === '3' ? 'selected' : '' }}>3 - Nyeri Non-Angina</option>
                                    <option value="4" {{ old('cp') === '4' ? 'selected' : '' }}>4 - Asimtomatik (Risiko Tinggi)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">Tipe 4 bobot risiko tertinggi</span>
                            </div>

                            <!-- 4. Tekanan Darah (trestbps) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_trestbps" class="font-bold text-[#0F1E1D]">4. Tekanan Darah *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">trestbps (mmHg)</span>
                                </div>
                                <input type="number" id="reg_trestbps" name="trestbps" min="70" max="250" value="{{ old('trestbps') }}" required oninput="updateSingleBadge('trestbps')" placeholder="Contoh: 130"
                                       class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-[#3C4947] font-medium">Normal: &lt;140 mmHg</span>
                                    <span id="badge_reg_trestbps" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 5. Kolesterol Total (chol) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_chol" class="font-bold text-[#0F1E1D]">5. Kolesterol Total *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">chol (mg/dL)</span>
                                </div>
                                <input type="number" id="reg_chol" name="chol" min="100" max="600" value="{{ old('chol') }}" required oninput="updateSingleBadge('chol')" placeholder="Contoh: 210"
                                       class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-[#3C4947] font-medium">Normal: &lt;200 mg/dL</span>
                                    <span id="badge_reg_chol" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 6. Gula Darah Puasa (fbs) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_fbs" class="font-bold text-[#0F1E1D]">6. Gula Puasa &gt; 120 *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">fbs</span>
                                </div>
                                <select id="reg_fbs" name="fbs" required
                                        class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('fbs') === null ? 'selected' : '' }}>Pilih Kadar Gula</option>
                                    <option value="0" {{ old('fbs') === '0' ? 'selected' : '' }}>0 - Tidak (&lt;= 120 mg/dL)</option>
                                    <option value="1" {{ old('fbs') === '1' ? 'selected' : '' }}>1 - Ya (&gt; 120 mg/dL)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">Kadar gula darah puasa</span>
                            </div>

                            <!-- 7. EKG Istirahat (restecg) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_restecg" class="font-bold text-[#0F1E1D]" title="0: Normal, 1: Kelainan gelombang ST-T, 2: Hipertrofi ventrikel kiri (LVH)">
                                        7. EKG Istirahat * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">restecg (0-2)</span>
                                </div>
                                <select id="reg_restecg" name="restecg" required
                                        class="h-10 w-full px-2.5 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('restecg') === null ? 'selected' : '' }}>Pilih EKG</option>
                                    <option value="0" {{ old('restecg') === '0' ? 'selected' : '' }}>0 - Normal</option>
                                    <option value="1" {{ old('restecg') === '1' ? 'selected' : '' }}>1 - Kelainan Gelombang ST-T</option>
                                    <option value="2" {{ old('restecg') === '2' ? 'selected' : '' }}>2 - Hipertrofi Ventrikel Kiri (LVH)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">LVH = indikasi penebalan jantung</span>
                            </div>

                            <!-- 8. Detak Jantung Maks. (thalach) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_thalach" class="font-bold text-[#0F1E1D]">8. Detak Maks. *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">thalach (bpm)</span>
                                </div>
                                <input type="number" id="reg_thalach" name="thalach" min="50" max="230" value="{{ old('thalach') }}" required oninput="updateSingleBadge('thalach')" placeholder="Contoh: 155"
                                       class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-[#3C4947] font-medium">Rentang: 50 – 230 bpm</span>
                                    <span id="badge_reg_thalach" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 9. Angina Olahraga (exang) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_exang" class="font-bold text-[#0F1E1D]">9. Angina Olahraga *</label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">exang</span>
                                </div>
                                <select id="reg_exang" name="exang" required
                                        class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('exang') === null ? 'selected' : '' }}>Pilih Nyeri Saat Aktivitas</option>
                                    <option value="0" {{ old('exang') === '0' ? 'selected' : '' }}>0 - Tidak Ada Nyeri Dada</option>
                                    <option value="1" {{ old('exang') === '1' ? 'selected' : '' }}>1 - Ya (Nyeri Muncul Saat Latihan)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">Nyeri dada induksi olahraga</span>
                            </div>

                            <!-- 10. Depresi Segmen ST (oldpeak) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_oldpeak" class="font-bold text-[#0F1E1D]" title="Depresi segmen ST yang diinduksi latihan relatif terhadap saat istirahat">
                                        10. Oldpeak ST * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">oldpeak (mm)</span>
                                </div>
                                <input type="number" step="0.1" id="reg_oldpeak" name="oldpeak" min="0" max="10" value="{{ old('oldpeak') }}" required oninput="updateSingleBadge('oldpeak')" placeholder="Contoh: 1.2"
                                       class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="text-[#3C4947] font-medium">Kritis: &gt;= 2.0 mm</span>
                                    <span id="badge_reg_oldpeak" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 11. Kemiringan Segmen ST (slope) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_slope" class="font-bold text-[#0F1E1D]" title="1: Menanjak (Upsloping), 2: Datar (Flat - risiko tinggi), 3: Menurun (Downsloping)">
                                        11. Kemiringan ST * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">slope (1-3)</span>
                                </div>
                                <select id="reg_slope" name="slope" required
                                        class="h-10 w-full px-2.5 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('slope') === null ? 'selected' : '' }}>Pilih Kemiringan</option>
                                    <option value="1" {{ old('slope') === '1' ? 'selected' : '' }}>1 - Menanjak (Upsloping)</option>
                                    <option value="2" {{ old('slope') === '2' ? 'selected' : '' }}>2 - Datar (Flat - Risiko Tinggi)</option>
                                    <option value="3" {{ old('slope') === '3' ? 'selected' : '' }}>3 - Menurun (Downsloping)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">Tipe 2 (Flat) berkorelasi iskemia</span>
                            </div>

                            <!-- 12. Jumlah Pembuluh Darah (ca) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_ca" class="font-bold text-[#0F1E1D]" title="Jumlah pembuluh darah utama (0-3) yang terwarnai fluoroskopi mengalami stenosis/penyumbatan">
                                        12. Pembuluh Tersumbat * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">ca (0-3)</span>
                                </div>
                                <select id="reg_ca" name="ca" required
                                        class="h-10 w-full px-2.5 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('ca') === null ? 'selected' : '' }}>Pilih Jumlah Pembuluh</option>
                                    <option value="0" {{ old('ca') === '0' ? 'selected' : '' }}>0 - Tidak Ada Pembuluh Tersumbat</option>
                                    <option value="1" {{ old('ca') === '1' ? 'selected' : '' }}>1 - 1 Pembuluh Tersumbat</option>
                                    <option value="2" {{ old('ca') === '2' ? 'selected' : '' }}>2 - 2 Pembuluh Tersumbat</option>
                                    <option value="3" {{ old('ca') === '3' ? 'selected' : '' }}>3 - 3 Pembuluh Tersumbat</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">&gt; 0 koefisien risiko tertinggi</span>
                            </div>

                            <!-- 13. Hasil Uji Perfusi Thallium (thal) -->
                            <div class="p-3.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl sm:col-span-2 lg:col-span-3 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <label for="reg_thal" class="font-bold text-[#0F1E1D]" title="3: Normal, 6: Cacat Tetap (Fixed defect / infark lama), 7: Cacat Reversibel (Reversible defect / iskemia aktif)">
                                        13. Hasil Uji Perfusi Thallium (Stress Test) * ℹ️
                                    </label>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">thal (3, 6, 7)</span>
                                </div>
                                <select id="reg_thal" name="thal" required
                                        class="h-10 w-full px-3 bg-white border border-[#E8ECEB] rounded-lg font-bold text-xs text-[#0F1E1D] focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none my-1">
                                    <option value="" disabled {{ old('thal') === null ? 'selected' : '' }}>Pilih Hasil Uji Thallium</option>
                                    <option value="3" {{ old('thal') === '3' ? 'selected' : '' }}>3 - Normal</option>
                                    <option value="6" {{ old('thal') === '6' ? 'selected' : '' }}>6 - Cacat Tetap (Fixed Defect / Infark Lama)</option>
                                    <option value="7" {{ old('thal') === '7' ? 'selected' : '' }}>7 - Cacat Reversibel (Reversible Defect / Iskemia Akut)</option>
                                </select>
                                <span class="text-[10px] text-[#3C4947] font-medium">Nilai 7 prediktor kuat prioritas antrean tinggi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden container for action type submit buttons -->
                </form>
            </div>

            <!-- Modal Footer (Sticky Bottom) -->
            <div class="px-4 sm:px-6 py-4 bg-[#F8FAFA] border-t border-[#E8ECEB] flex flex-col-reverse sm:flex-row sm:flex-wrap items-stretch sm:items-center justify-end gap-2.5 sm:gap-3 shrink-0">
                <button type="button"
                        onclick="closeRegisterPatientModal()"
                        class="px-5 py-2.5 rounded-xl border border-[#E8ECEB] bg-white hover:bg-[#F8FAFA] text-[#3C4947] text-xs font-bold transition btn-hover-lift text-center">
                    Batal
                </button>

                <!-- OPSI 1: Simpan Saja -->
                <button type="button"
                        onclick="submitRegisterForm('save_only')"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-[#00B9AD] hover:bg-[#E6F7F4] text-[#006A63] font-bold text-xs shadow-sm transition btn-hover-lift">
                    <svg class="w-4 h-4 text-[#006A63] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Data Pasien</span>
                </button>

                <!-- OPSI 2: Simpan & Langsung Proses Antrean -->
                <button type="button"
                        id="btnSubmitRegisterProcess"
                        onclick="submitRegisterForm('save_and_process')"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition btn-hover-lift">
                    <svg class="w-4 h-4 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>⚡ Simpan & Proses Antrean</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- INTERACTIVE POP-UP MODAL: DATA KLINIS & KONFIRMASI ANTREAN (PASIEN LAMA)  -->
    <!-- ========================================================================= -->
    <div id="clinicalDataModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/50 hidden overflow-y-auto">
        <div class="relative w-[95%] sm:w-full max-w-4xl bg-white rounded-2xl border border-[#E8ECEB] shadow-2xl flex flex-col max-h-[90vh] overflow-hidden">
            
            <!-- Modal Header (Sticky Top) -->
            <div class="px-4 sm:px-6 py-4 bg-[#E6F7F4] border-b border-[#E8ECEB] text-[#0F1E1D] flex items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#006A63] flex items-center justify-center font-bold flex-shrink-0 border border-[#00B9AD]/30 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-bold text-base text-[#0F1E1D]">Data Rekam Medis Pasien Terdaftar</h2>
                            <span id="modalPatientBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#00B9AD] text-white">
                                Pasien (Simulasi)
                            </span>
                        </div>
                        <p class="text-[11px] text-[#3C4947] font-medium">Data pemeriksaan di bawah ini diambil secara otomatis dari rekam medis pasien untuk menentukan prioritas antrean.</p>
                    </div>
                </div>
                <button type="button" onclick="closeClinicalModal()" class="w-8 h-8 rounded-full bg-white hover:bg-[#F8FAFA] text-[#3C4947] border border-[#E8ECEB] flex items-center justify-center text-xl font-bold transition">
                    &times;
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-4 sm:p-6 overflow-y-auto flex-1 space-y-5">
                
                <!-- Alert Notifikasi Jika Pasien Sudah Punya Antrean Hari Ini -->
                <div id="duplicateQueueAlert" class="hidden p-4 rounded-xl bg-[#FFF3E0] border-l-4 border-l-[#F57C00] border-y border-r border-[#FFE4C4] flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg bg-[#F57C00] text-white flex items-center justify-center flex-shrink-0 font-bold text-xs mt-0.5">
                        !
                    </div>
                    <div class="text-xs text-[#0F1E1D] flex-1">
                        <strong class="font-bold text-[#C65102] text-sm block">Perhatian: Pasien Sudah Memiliki Nomor Antrean Hari Ini!</strong>
                        <div id="duplicateQueueMessage" class="mt-0.5 font-medium leading-relaxed">
                            Pasien ini tercatat sudah mendapatkan nomor antrean pada hari ini. Anda tetap dapat memproses ulang untuk menerbitkan nomor antrean baru.
                        </div>
                    </div>
                </div>

                <!-- Bar Identitas Pasien Terpilih -->
                <div class="p-4 rounded-xl bg-[#F8FAFA] border border-[#E8ECEB] grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-[#3C4947] uppercase tracking-wider">NIK PASIEN</span>
                        <div id="displayNik" class="font-bold text-sm text-[#0F1E1D] font-mono mt-0.5">-</div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#3C4947] uppercase tracking-wider">ID PASIEN</span>
                        <div id="displayCode" class="font-bold text-sm text-[#006A63] font-mono mt-0.5">-</div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#3C4947] uppercase tracking-wider">NAMA PASIEN</span>
                        <div id="displayName" class="font-bold text-sm text-[#0F1E1D] mt-0.5">-</div>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-[#3C4947] uppercase tracking-wider">USIA & GENDER</span>
                        <div id="displayDemographics" class="font-bold text-sm text-[#0F1E1D] mt-0.5">-</div>
                    </div>
                </div>

                <!-- Form Pemrosesan 13 Parameter Klinis -->
                <form id="queueProcessForm" method="POST" action="{{ route('perawat.antrean.proses.store') }}" class="no-auto-loading">
                    @csrf
                    <input type="hidden" id="formPatientId" name="patient_id" value="">

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                <h3 class="font-bold text-sm text-[#0F1E1D]">Data Pemeriksaan Pasien (13 Parameter)</h3>
                            </div>
                            <span class="text-xs font-bold text-[#006A63] bg-[#E6F7F4] px-2.5 py-0.5 rounded-full border border-[#00B9AD]/30">13/13 Terpenuhi</span>
                        </div>

                        <!-- Grid 13 Atribut Klinis Read-Only -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 text-xs">
                            <!-- 1. Usia (age) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">1. Usia</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">age</span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <input type="number" id="inp_age" name="age" readonly required class="font-bold text-base text-[#0F1E1D] bg-transparent outline-none w-16">
                                    <span class="text-[#3C4947] font-medium">tahun</span>
                                </div>
                            </div>

                            <!-- 2. Jenis Kelamin (sex) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">2. Jenis Kelamin</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">sex</span>
                                </div>
                                <input type="hidden" id="inp_sex" name="sex" required>
                                <div id="lbl_sex" class="mt-1 font-bold text-sm text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 3. Tipe Nyeri Dada (cp) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="1: Angina Tipikal, 2: Angina Atipikal, 3: Non-Angina, 4: Asimtomatik">3. Nyeri Dada ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">cp</span>
                                </div>
                                <input type="hidden" id="inp_cp" name="cp" required>
                                <div id="lbl_cp" class="mt-1 font-bold text-xs text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 4. Tekanan Darah (trestbps) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">4. Tekanan Darah</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">trestbps</span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <input type="number" id="inp_trestbps" name="trestbps" readonly required class="font-bold text-base text-[#0F1E1D] bg-transparent outline-none w-16">
                                    <span class="text-[#3C4947] font-medium">mmHg</span>
                                </div>
                                <div class="mt-1">
                                    <span id="lbl_badge_trestbps" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 5. Kolesterol Serum (chol) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">5. Kolesterol</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">chol</span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <input type="number" id="inp_chol" name="chol" readonly required class="font-bold text-base text-[#0F1E1D] bg-transparent outline-none w-16">
                                    <span class="text-[#3C4947] font-medium">mg/dL</span>
                                </div>
                                <div class="mt-1">
                                    <span id="lbl_badge_chol" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 6. Gula Darah Puasa (fbs) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">6. Gula Puasa</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">fbs</span>
                                </div>
                                <input type="hidden" id="inp_fbs" name="fbs" required>
                                <div id="lbl_fbs" class="mt-1 font-bold text-sm text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 7. Hasil EKG (restecg) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="0: Normal, 1: Kelainan ST-T, 2: LVH">7. EKG Istirahat ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">restecg</span>
                                </div>
                                <input type="hidden" id="inp_restecg" name="restecg" required>
                                <div id="lbl_restecg" class="mt-1 font-bold text-xs text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 8. Denyut Jantung Maks. (thalach) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">8. Detak Maks.</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">thalach</span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <input type="number" id="inp_thalach" name="thalach" readonly required class="font-bold text-base text-[#0F1E1D] bg-transparent outline-none w-16">
                                    <span class="text-[#3C4947] font-medium">bpm</span>
                                </div>
                                <div class="mt-1">
                                    <span id="lbl_badge_thalach" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 9. Angina Aktivitas (exang) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold">9. Angina Olahraga</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">exang</span>
                                </div>
                                <input type="hidden" id="inp_exang" name="exang" required>
                                <div id="lbl_exang" class="mt-1 font-bold text-sm text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 10. Oldpeak ST (oldpeak) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="Depresi segmen ST latihan. >= 2.0 mm menandakan iskemia signifikan.">10. Oldpeak ST ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">oldpeak</span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <input type="text" id="inp_oldpeak" name="oldpeak" readonly required class="font-bold text-base text-[#0F1E1D] bg-transparent outline-none w-16">
                                    <span class="text-[#3C4947] font-medium">mm</span>
                                </div>
                                <div class="mt-1">
                                    <span id="lbl_badge_oldpeak" class="hidden text-[9px] font-extrabold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>

                            <!-- 11. Kemiringan ST (slope) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="1: Menanjak, 2: Datar (Flat - risiko tinggi), 3: Menurun">11. Kemiringan ST ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">slope</span>
                                </div>
                                <input type="hidden" id="inp_slope" name="slope" required>
                                <div id="lbl_slope" class="mt-1 font-bold text-xs text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 12. Pembuluh Darah (ca) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="Jumlah pembuluh darah utama (0-3) yang terwarnai fluoroskopi mengalami stenosis">12. Pembuluh Utama ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">ca</span>
                                </div>
                                <input type="hidden" id="inp_ca" name="ca" required>
                                <div id="lbl_ca" class="mt-1 font-bold text-xs text-[#0F1E1D] truncate">-</div>
                            </div>

                            <!-- 13. Hasil Thalium (thal) -->
                            <div class="p-3 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl sm:col-span-2 lg:col-span-3 flex flex-col justify-between">
                                <div class="flex items-center justify-between text-[#006A63]">
                                    <span class="font-bold" title="3: Normal, 6: Cacat Tetap, 7: Cacat Reversibel (Iskemia akut)">13. Hasil Perfusi Thallium ℹ️</span>
                                    <span class="font-mono text-[10px] text-[#006A63] font-bold">thal</span>
                                </div>
                                <input type="hidden" id="inp_thal" name="thal" required>
                                <div id="lbl_thal" class="mt-1 font-bold text-xs text-[#0F1E1D] truncate">-</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer (Sticky Bottom) -->
            <div class="px-4 sm:px-6 py-4 bg-[#F8FAFA] border-t border-[#E8ECEB] flex flex-col-reverse sm:flex-row sm:flex-wrap items-stretch sm:items-center justify-end gap-2.5 sm:gap-3 shrink-0">
                <button type="button"
                        onclick="closeClinicalModal()"
                        class="px-5 py-2.5 rounded-xl border border-[#E8ECEB] bg-white hover:bg-[#F8FAFA] text-[#3C4947] text-xs font-bold transition btn-hover-lift text-center">
                    Batal
                </button>

                <button type="button"
                        id="btnSubmitQueueProcess"
                        onclick="submitQueueProcessForm()"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition btn-hover-lift">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span id="submitBtnText">Proses Antrean</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL LOADING STATE EVALUASI MODEL                                        -->
    <!-- ========================================================================= -->
    <div id="loadingModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-[95%] sm:w-full max-h-[90vh] overflow-y-auto text-center shadow-2xl border border-[#E8ECEB] space-y-4">
            <!-- Spinner -->
            <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
                <div class="w-20 h-20 rounded-full border-4 border-[#E6F7F4] border-t-[#00B9AD] animate-spin"></div>
                <div class="absolute inset-0 flex items-center justify-center text-[#006A63]">
                    <svg class="w-8 h-8 animate-pulse text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-lg text-[#0F1E1D]">Memproses Evaluasi Antrean...</h3>
                <p class="text-xs text-[#3C4947] mt-1.5 font-medium leading-relaxed">
                    Menghubungi layanan inferensi Python FastAPI untuk mengevaluasi 13 atribut klinis dan menerbitkan nomor tiket antrean resmi.
                </p>
            </div>

            <div class="p-3 bg-[#E6F7F4] rounded-xl border border-[#00B9AD]/30 text-[11px] text-[#006A63] font-bold flex items-center justify-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#00B9AD] animate-ping"></span>
                <span>Inferensi Machine Learning Aktif</span>
            </div>

            <div class="pt-2">
                <button type="button"
                        onclick="hideLoadingModal()"
                        class="text-xs text-[#006A63] hover:text-[#BA1A1A] font-bold underline transition">
                    Batalkan & Tutup Layar Tunggu
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let searchResultsData = [];

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function openRegisterPatientModalFromSearch() {
        const q = (document.getElementById('searchInput')?.value || '').trim();
        openRegisterPatientModal(q);
    }

    function triggerSearch() {
        const query = document.getElementById('searchInput').value.trim();
        const container = document.getElementById('patientListContainer');
        const countLabel = document.getElementById('patientCountLabel');
        const clearBtn = document.getElementById('clearSearchBtn');

        if (clearBtn) {
            if (query.length > 0) clearBtn.classList.remove('hidden');
            else clearBtn.classList.add('hidden');
        }

        if (!query) {
            container.innerHTML = `
                <div class="p-8 text-center flex flex-col items-center justify-center">
                    <div class="w-12 h-12 rounded-2xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center mb-3 border border-[#00B9AD]/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <h4 class="font-bold text-[#0F1E1D] text-sm">Kata Kunci Pencarian Kosong</h4>
                    <p class="text-xs text-[#3C4947] mt-1 max-w-md font-medium">
                        Silakan masukkan NIK Pasien, ID Pasien, atau Nama Pasien untuk mencari data, atau daftarkan pasien simulasi baru.
                    </p>
                    <button type="button"
                            onclick="openRegisterPatientModal()"
                            class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Daftar Pasien Baru (Simulasi)</span>
                    </button>
                </div>
            `;
            countLabel.innerText = 'Silakan masukkan kata kunci';
            return;
        }

        container.innerHTML = `
            <div class="p-8 text-center text-xs text-[#006A63] font-bold">
                <div class="inline-block w-6 h-6 border-2 border-[#00B9AD] border-t-transparent rounded-full animate-spin mb-2"></div>
                <div>Mencari data pasien (simulasi)...</div>
            </div>
        `;

        fetch(`{{ route('perawat.antrean.search') }}?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                searchResultsData = data;
                if (data.length === 0) {
                    const safeQuery = escapeHtml(query);
                    countLabel.innerText = 'Tidak ada pasien ditemukan';
                    container.innerHTML = `
                        <div class="p-10 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#FFF3E0] text-[#F57C00] flex items-center justify-center mb-3 border border-[#FFE4C4]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <h4 class="font-bold text-[#0F1E1D] text-sm">Pasien Belum Terdaftar</h4>
                            <p class="text-xs text-[#3C4947] mt-1 max-w-md font-medium">
                                Tidak ada data pasien simulasi yang cocok dengan pencarian "<strong>${safeQuery}</strong>". Ingin mendaftarkan pasien baru?
                            </p>
                            <button type="button"
                                    onclick="openRegisterPatientModalFromSearch()"
                                    class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>Daftar Pasien Baru (Simulasi)</span>
                            </button>
                        </div>
                    `;
                    return;
                }

                countLabel.innerText = `Ditemukan ${data.length} Pasien (Simulasi)`;

                container.innerHTML = data.map((patient, idx) => {
                    return `
                        <div id="patient-row-${patient.id}"
                             class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#F8FAFA] transition duration-150">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#E6F7F4] text-[#006A63] font-bold text-xs flex items-center justify-center flex-shrink-0 border border-[#00B9AD]/30">
                                    P${idx + 1}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-sm text-[#0F1E1D] font-mono whitespace-nowrap">NIK: ${escapeHtml(patient.masked_nik)}</span>
                                        <span class="text-xs text-[#00B9AD] hidden sm:inline">•</span>
                                        <span class="font-mono text-xs font-extrabold text-[#006A63] whitespace-nowrap">ID: ${escapeHtml(patient.patient_code)}</span>
                                        <span class="text-xs text-[#00B9AD] hidden sm:inline">•</span>
                                        <span class="text-xs font-bold text-[#0F1E1D] whitespace-nowrap">${escapeHtml(patient.display_name)}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-2 flex-wrap">
                                        <span class="inline-flex items-center gap-1 text-[11px] text-[#006A63] bg-[#E6F7F4] px-2.5 py-0.5 rounded-full font-bold border border-[#00B9AD]/30" style="white-space: nowrap;">
                                            <svg class="w-3 h-3 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>13 Data Pemeriksaan Lengkap</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <button type="button"
                                        onclick="openClinicalModalByIndex(${idx})"
                                        class="w-full sm:w-auto px-4 py-2 rounded-xl text-xs font-bold border border-[#00B9AD] text-[#006A63] hover:bg-[#00B9AD] hover:text-white transition duration-150 shadow-sm btn-hover-lift whitespace-nowrap">
                                    Pilih / Lihat Rekam Medis
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            })
            .catch(err => {
                container.innerHTML = `<div class="p-6 text-xs text-[#BA1A1A] font-bold text-center">Gagal mencari pasien. Silakan coba kembali.</div>`;
            });
    }

    // Modal Pendaftaran Pasien Baru
    function openRegisterPatientModal(initialValue = '') {
        const modal = document.getElementById('registerPatientModal');
        modal.classList.remove('hidden');

        if (initialValue) {
            if (/^\d+/.test(initialValue) || initialValue.includes('*')) {
                const nikInput = document.getElementById('reg_nik_masked');
                if (!nikInput.value) nikInput.value = initialValue;
            } else {
                const nameInput = document.getElementById('reg_name');
                if (!nameInput.value) nameInput.value = initialValue;
            }
        }
    }

    function closeRegisterPatientModal() {
        document.getElementById('registerPatientModal').classList.add('hidden');
    }

    function submitRegisterForm(actionType) {
        const form = document.getElementById('registerPatientForm');
        if (!form) return;

        // Validasi HTML5 sebelum kirim
        if (form.checkValidity && !form.checkValidity()) {
            form.reportValidity();
            return;
        }

        let hiddenInput = form.querySelector('input[name="action_type"]');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'action_type';
            form.appendChild(hiddenInput);
        }
        hiddenInput.value = actionType;

        if (actionType === 'save_and_process') {
            showLoadingModal();
        } else if (typeof window.showJanteraPageLoader === 'function') {
            window.showJanteraPageLoader('Menyimpan data pasien...');
        }

        form.submit();
    }

    function generateSimulatedNik() {
        const randomSuffix = Math.floor(1000 + Math.random() * 9000);
        document.getElementById('reg_nik_masked').value = `737101180565${randomSuffix}`;
    }

    // Real-Time Clinical Badge Helper
    function updateSingleBadge(type) {
        const input = document.getElementById('reg_' + type);
        const badge = document.getElementById('badge_reg_' + type);
        if (!input || !badge) return;

        const val = parseFloat(input.value);
        if (isNaN(val)) {
            badge.classList.add('hidden');
            return;
        }

        badge.classList.remove('hidden');

        if (type === 'trestbps') {
            if (val >= 140) {
                badge.innerText = 'Tinggi (>=140 mmHg)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else {
                badge.innerText = 'Normal (<140)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        } else if (type === 'chol') {
            if (val >= 240) {
                badge.innerText = 'Tinggi (>=240 mg/dL)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else if (val >= 200) {
                badge.innerText = 'Batas Tinggi';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-amber-100 text-[#78350F] border border-amber-400 inline-block';
            } else {
                badge.innerText = 'Normal (<200)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        } else if (type === 'thalach') {
            if (val < 100) {
                badge.innerText = 'Detak Rendah (<100)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-amber-100 text-[#78350F] border border-amber-400 inline-block';
            } else {
                badge.innerText = 'Optimal (>=100)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        } else if (type === 'oldpeak') {
            if (val >= 2.0) {
                badge.innerText = 'Depresi ST Signifikan';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else {
                badge.innerText = 'Normal/Ringan (<2.0)';
                badge.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        }
    }

    function updateAllRegisterBadges() {
        ['trestbps', 'chol', 'thalach', 'oldpeak'].forEach(t => updateSingleBadge(t));
    }

    // Bersihkan Kolom Pencarian
    function clearSearchInput() {
        const input = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearSearchBtn');
        if (input) input.value = '';
        if (clearBtn) clearBtn.classList.add('hidden');
        triggerSearch();
    }

    // Quick Fill Simulasi: Pasien Risiko Tinggi (Prioritas - Kategori A)
    function fillHighRiskDemo() {
        document.getElementById('reg_name').value = 'Budi Santoso (Simulasi)';
        document.getElementById('reg_nik_masked').value = '7371011805650099';
        document.getElementById('reg_age').value = 67;
        document.getElementById('reg_sex').value = '1';
        document.getElementById('reg_cp').value = '4'; // Asimtomatik / Silent ischemia
        document.getElementById('reg_trestbps').value = 160;
        document.getElementById('reg_chol').value = 286;
        document.getElementById('reg_fbs').value = '0';
        document.getElementById('reg_restecg').value = '2'; // LVH
        document.getElementById('reg_thalach').value = 108; // Detak puncak rendah
        document.getElementById('reg_exang').value = '1'; // Angina latihan
        document.getElementById('reg_oldpeak').value = '2.5'; // ST depresi dalam
        document.getElementById('reg_slope').value = '2'; // Flat
        document.getElementById('reg_ca').value = '2'; // 2 pembuluh tersumbat
        document.getElementById('reg_thal').value = '7'; // Reversible defect
        updateAllRegisterBadges();
    }

    // Quick Fill Simulasi: Pasien Reguler (Risiko Rendah - Kategori B)
    function fillRegularDemo() {
        document.getElementById('reg_name').value = 'Siti Aminah (Simulasi)';
        document.getElementById('reg_nik_masked').value = '7371012408700011';
        document.getElementById('reg_age').value = 38;
        document.getElementById('reg_sex').value = '0';
        document.getElementById('reg_cp').value = '1'; // Typical angina
        document.getElementById('reg_trestbps').value = 112;
        document.getElementById('reg_chol').value = 175;
        document.getElementById('reg_fbs').value = '0';
        document.getElementById('reg_restecg').value = '0'; // Normal
        document.getElementById('reg_thalach').value = 172; // Detak normal tinggi
        document.getElementById('reg_exang').value = '0'; // Tidak ada angina
        document.getElementById('reg_oldpeak').value = '0.2'; // ST normal
        document.getElementById('reg_slope').value = '1'; // Upsloping
        document.getElementById('reg_ca').value = '0'; // Tidak ada pembuluh tersumbat
        document.getElementById('reg_thal').value = '3'; // Normal
        updateAllRegisterBadges();
    }

    // Kosongkan Form Simulasi
    function clearRegisterForm() {
        document.getElementById('reg_name').value = '';
        document.getElementById('reg_nik_masked').value = '';
        document.getElementById('reg_age').value = '';
        document.getElementById('reg_sex').value = '';
        document.getElementById('reg_cp').value = '';
        document.getElementById('reg_trestbps').value = '';
        document.getElementById('reg_chol').value = '';
        document.getElementById('reg_fbs').value = '';
        document.getElementById('reg_restecg').value = '';
        document.getElementById('reg_thalach').value = '';
        document.getElementById('reg_exang').value = '';
        document.getElementById('reg_oldpeak').value = '';
        document.getElementById('reg_slope').value = '';
        document.getElementById('reg_ca').value = '';
        document.getElementById('reg_thal').value = '';
        updateAllRegisterBadges();
    }

    // Modal Rekam Medis Pasien Terdaftar
    function openClinicalModalByIndex(index) {
        const patient = searchResultsData[index];
        if (!patient) return;

        document.getElementById('clinicalDataModal').classList.remove('hidden');

        document.getElementById('formPatientId').value = patient.id;
        document.getElementById('displayNik').innerText = patient.masked_nik;
        document.getElementById('displayCode').innerText = patient.patient_code;
        document.getElementById('displayName').innerText = patient.display_name;
        document.getElementById('modalPatientBadge').innerText = `${patient.patient_code} Terpilih`;

        const c = patient.clinical;
        document.getElementById('displayDemographics').innerText = `${c.age} Tahun, ${c.sex_label}`;

        const alertBox = document.getElementById('duplicateQueueAlert');
        const submitBtnText = document.getElementById('submitBtnText');
        const submitBtn = document.getElementById('btnSubmitQueueProcess');

        if (alertBox) alertBox.classList.add('hidden');
        if (submitBtnText) submitBtnText.innerText = 'Proses Antrean';
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        // Isi 13 Atribut Klinis
        document.getElementById('inp_age').value = c.age;
        document.getElementById('inp_sex').value = c.sex;
        document.getElementById('lbl_sex').innerText = `${c.sex} (${c.sex_label})`;

        document.getElementById('inp_cp').value = c.cp;
        document.getElementById('lbl_cp').innerText = c.cp_label;

        document.getElementById('inp_trestbps').value = c.trestbps;
        const bTrest = document.getElementById('lbl_badge_trestbps');
        if (bTrest) {
            bTrest.classList.remove('hidden');
            if (c.trestbps >= 140) {
                bTrest.innerText = 'Tinggi (>=140 mmHg)';
                bTrest.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else {
                bTrest.innerText = 'Normal (<140)';
                bTrest.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        }

        document.getElementById('inp_chol').value = c.chol;
        const bChol = document.getElementById('lbl_badge_chol');
        if (bChol) {
            bChol.classList.remove('hidden');
            if (c.chol >= 240) {
                bChol.innerText = 'Tinggi (>=240 mg/dL)';
                bChol.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else if (c.chol >= 200) {
                bChol.innerText = 'Batas Tinggi';
                bChol.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-amber-100 text-[#78350F] border border-amber-400 inline-block';
            } else {
                bChol.innerText = 'Normal (<200)';
                bChol.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        }

        document.getElementById('inp_fbs').value = c.fbs;
        document.getElementById('lbl_fbs').innerText = c.fbs_label;

        document.getElementById('inp_restecg').value = c.restecg;
        document.getElementById('lbl_restecg').innerText = c.restecg_label;

        document.getElementById('inp_thalach').value = c.thalach;
        const bThalach = document.getElementById('lbl_badge_thalach');
        if (bThalach) {
            bThalach.classList.remove('hidden');
            if (c.thalach < 100) {
                bThalach.innerText = 'Detak Rendah (<100)';
                bThalach.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-amber-100 text-[#78350F] border border-amber-400 inline-block';
            } else {
                bThalach.innerText = 'Optimal (>=100)';
                bThalach.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        }

        document.getElementById('inp_exang').value = c.exang;
        document.getElementById('lbl_exang').innerText = c.exang_label;

        document.getElementById('inp_oldpeak').value = c.oldpeak;
        const bOld = document.getElementById('lbl_badge_oldpeak');
        if (bOld) {
            bOld.classList.remove('hidden');
            if (parseFloat(c.oldpeak) >= 2.0) {
                bOld.innerText = 'Depresi ST Signifikan';
                bOld.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-900 border border-rose-400 inline-block';
            } else {
                bOld.innerText = 'Normal/Ringan (<2.0)';
                bOld.className = 'text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-emerald-100 text-[#004D46] border border-emerald-400 inline-block';
            }
        }

        document.getElementById('inp_slope').value = c.slope;
        document.getElementById('lbl_slope').innerText = c.slope_label;

        document.getElementById('inp_ca').value = c.ca;
        document.getElementById('lbl_ca').innerText = c.ca_label;

        document.getElementById('inp_thal').value = c.thal;
        document.getElementById('lbl_thal').innerText = c.thal_label;
    }

    function closeClinicalModal() {
        document.getElementById('clinicalDataModal').classList.add('hidden');
    }

    function submitQueueProcessForm() {
        const form = document.getElementById('queueProcessForm');
        if (!form) return;

        const patientId = document.getElementById('formPatientId').value;
        if (!patientId) {
            alert('Silakan pilih data pasien terlebih dahulu.');
            return;
        }

        if (form.checkValidity && !form.checkValidity()) {
            form.reportValidity();
            return;
        }

        showLoadingModal();

        form.submit();
    }

    let loadingSafetyTimer = null;

    function showLoadingModal() {
        const modal = document.getElementById('loadingModal');
        if (modal) {
            modal.classList.remove('hidden');
        }

        const qBtn = document.getElementById('btnSubmitQueueProcess');
        if (qBtn) {
            qBtn.disabled = true;
            qBtn.classList.add('opacity-80', 'cursor-wait');
        }
        const rBtn = document.getElementById('btnSubmitRegisterProcess');
        if (rBtn) {
            rBtn.disabled = true;
            rBtn.classList.add('opacity-80', 'cursor-wait');
        }

        clearTimeout(loadingSafetyTimer);
        loadingSafetyTimer = setTimeout(() => {
            hideLoadingModal();
        }, 8000);
    }

    function hideLoadingModal() {
        clearTimeout(loadingSafetyTimer);
        const modal = document.getElementById('loadingModal');
        if (modal) {
            modal.classList.add('hidden');
        }

        const qBtn = document.getElementById('btnSubmitQueueProcess');
        if (qBtn) {
            qBtn.disabled = false;
            qBtn.classList.remove('opacity-80', 'cursor-wait');
        }
        const rBtn = document.getElementById('btnSubmitRegisterProcess');
        if (rBtn) {
            rBtn.disabled = false;
            rBtn.classList.remove('opacity-80', 'cursor-wait');
        }
    }

    // Dukungan tombol Enter & Debounce Live Search (300ms)
    let searchDebounceTimer;
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearchBtn');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (clearBtn) {
                if (query.length > 0) clearBtn.classList.remove('hidden');
                else clearBtn.classList.add('hidden');
            }

            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                triggerSearch();
            }, 300);
        });

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                triggerSearch();
            }
        });
    }

    // Otomatis picu pencarian jika ada pasien baru terdaftar dari session
    document.addEventListener('DOMContentLoaded', function() {
        if (searchInput && searchInput.value.trim() !== '') {
            if (clearBtn) clearBtn.classList.remove('hidden');
            triggerSearch();
        }
        updateAllRegisterBadges();
    });
</script>
@endpush
@endsection
