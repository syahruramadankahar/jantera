@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')

@section('content')
<div class="w-full max-w-[1024px] flex flex-col items-center">
    <!-- Container Split-Screen Simetris & Modern (12 Kolom Grid) -->
    <div class="w-full bg-white rounded-2xl shadow-[0_4px_24px_rgba(0,106,99,0.08)] border border-[#E8ECEB] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- ========================================================================= -->
        <!-- PANEL KIRI: Identitas & Branding JANTERA (lg:col-span-5)                  -->
        <!-- ========================================================================= -->
        <div class="lg:col-span-5 bg-[#00B9AD] text-white p-6 sm:p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden"
             style="background: linear-gradient(153.07deg, #00B9AD 0%, #008F85 100%);">

            <div>
                <!-- Header Logo JANTERA & Badge C2 Model -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white text-[#00B9AD] flex items-center justify-center shadow-sm flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-poppins font-bold text-xl tracking-wide text-white">JANTERA</span>
                            <span class="bg-white text-[#006A63] text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider shadow-sm">C2 MODEL</span>
                        </div>
                        <p class="text-xs text-white font-medium">Sistem Evaluasi Risiko & Layanan Antrean</p>
                    </div>
                </div>

                <!-- Konten Tengah: Judul & Deskripsi Sistem -->
                <div class="mt-8">
                    <h1 class="font-poppins font-bold text-2xl lg:text-[26px] text-white leading-snug">
                        Penilaian Awal Risiko Penyakit Jantung
                    </h1>
                    <p class="text-xs lg:text-sm text-white font-normal leading-relaxed mt-3">
                        Aplikasi bantu bagi petugas kesehatan untuk menentukan prioritas dan nomor antrean pasien berdasarkan data rekam medis.
                    </p>
                </div>

                <!-- 3 Fitur Utama -->
                <div class="mt-8 space-y-3.5 text-xs text-white">
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-[11px] flex-shrink-0 mt-0.5 shadow-sm">
                            ✓
                        </div>
                        <div>
                            <span class="font-bold text-white block">13 Data Pemeriksaan Pasien</span>
                            <span class="text-white leading-relaxed block mt-0.5">Berbasis dataset Cleveland terstandarisasi untuk penentuan antrean akurat.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-[11px] flex-shrink-0 mt-0.5 shadow-sm">
                            ✓
                        </div>
                        <div>
                            <span class="font-bold text-white block">Penentuan Antrean Cepat</span>
                            <span class="text-white leading-relaxed block mt-0.5">Penetapan kategori antrean Prioritas (A) dan Reguler (B).</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-[11px] flex-shrink-0 mt-0.5 shadow-sm">
                            ✓
                        </div>
                        <div>
                            <span class="font-bold text-white block">Catatan Aktivitas Otomatis</span>
                            <span class="text-white leading-relaxed block mt-0.5">Rekam jejak setiap aksi perawat dan admin secara akuntabel.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Panel Kiri -->
            <div class="pt-6 mt-8 border-t border-white/25 flex items-center justify-between text-xs text-white font-semibold">
                <span>Prototipe Akademik Jalur C (Kasus C2)</span>
                <span class="bg-white font-mono text-[11px] font-bold px-2 py-0.5 rounded text-[#006A63] shadow-sm">v2.4-prod</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- PANEL KANAN: Form Autentikasi Pengguna (lg:col-span-7)                    -->
        <!-- ========================================================================= -->
        <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center bg-white">
            <div>
                <!-- Header Form Masuk -->
                <div>
                    <h2 class="font-poppins font-bold text-2xl text-[#0F1E1D]">Masuk ke Sistem</h2>
                    <p class="text-xs sm:text-sm text-[#3C4947] font-medium mt-1">
                        Silakan masukkan email dan kata sandi akun Anda.
                    </p>
                </div>

                <!-- Tab Pemilih Peran Visual (PILIH PERAN PENGGUNA) -->
                <div class="mt-5">
                    <label class="block text-[11px] font-bold text-[#3C4947] tracking-[0.55px] uppercase mb-2">
                        PILIH PERAN PENGGUNA
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3" id="roleSelector">
                        <!-- Tombol Perawat -->
                        <button type="button"
                                id="btnRolePerawat"
                                onclick="selectRole('perawat')"
                                class="h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#00B9AD] bg-[#E6F7F4] text-[#006A63] font-bold text-xs transition duration-150 shadow-sm btn-hover-lift">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#00B9AD] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2"/>
                                <path d="M8 12h8"/>
                                <path d="M12 8v8"/>
                            </svg>
                            <span>Petugas / Perawat</span>
                        </button>

                        <!-- Tombol Admin -->
                        <button type="button"
                                id="btnRoleAdmin"
                                onclick="selectRole('admin')"
                                class="h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#E8ECEB] bg-white text-[#3C4947] font-semibold text-xs hover:bg-[#E6F7F4] hover:text-[#006A63] hover:border-[#00B9AD] transition duration-150 btn-hover-lift">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#006A63] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <span>Admin Sistem</span>
                        </button>
                    </div>
                </div>

                <!-- Pesan Notifikasi Status / Error Flash (Tunggal, anti-duplikat) -->
                @php
                    $flashSuccessMessage = session('success') ?? session('status');
                @endphp
                @if($flashSuccessMessage)
                    <div class="mt-4 p-3 bg-[#E8F5E9] border border-[#2E7D32]/30 text-[#2E7D32] font-semibold text-xs rounded-lg flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2E7D32] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>{{ $flashSuccessMessage }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-4 p-3 bg-[#FFDAD6]/50 border border-[#BA1A1A]/30 text-[#BA1A1A] font-semibold text-xs rounded-lg flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#BA1A1A] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div class="flex-1 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
                    @csrf

                    <!-- Input: Alamat Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">
                            Alamat Email
                        </label>
                        <div class="relative rounded-lg">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', 'sari.demo@jantera.local') }}"
                                   required
                                   autofocus
                                   placeholder="contoh: sari.demo@jantera.local"
                                   class="h-11 w-full pl-10 pr-4 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] focus:outline-none transition duration-150">
                        </div>
                    </div>

                    <!-- Input: Kata Sandi -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="text-xs font-bold text-[#0F1E1D]">
                                Kata Sandi
                            </label>
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-semibold text-[#006A63] hover:text-[#00B9AD] hover:underline transition">
                                Lupa Kata Sandi?
                            </a>
                        </div>
                        <div class="relative rounded-lg">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   value="Perawat@Demo2026!"
                                   required
                                   placeholder="••••••••"
                                   class="h-11 w-full pl-10 pr-11 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] focus:outline-none transition duration-150">
                            <button type="button"
                                    id="togglePasswordBtn"
                                    onclick="togglePasswordVisibility()"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#2D3B39] hover:text-[#006A63]">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Checkbox Ingat Sesi -->
                    <div class="flex items-center pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox"
                                   name="remember"
                                   id="remember"
                                   checked
                                   class="w-4 h-4 rounded text-[#00B9AD] border border-[#CBD5D3] focus:ring-[#00B9AD] accent-[#00B9AD]">
                            <span class="text-xs text-[#2D3B39] font-semibold">Ingat sesi masuk ini</span>
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit"
                            class="w-full h-11 bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-sm rounded-lg flex items-center justify-center gap-2 transition duration-150 shadow-sm btn-hover-lift">
                        <span>Masuk ke Aplikasi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <!-- Callout Box: Informasi Data Simulasi -->
                <div class="mt-5 p-3.5 rounded-r-xl bg-[#FFF7ED] border-l-4 border-l-[#EA580C] border-y border-r border-[#FDBA74] text-xs">
                    <div class="flex items-center gap-1.5 text-[#9A3412] font-bold tracking-wide uppercase text-[11px]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#C2410C] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <span>INFORMASI DATA SIMULASI</span>
                    </div>
                    <p class="text-[#0F1E1D] mt-1 leading-relaxed font-medium text-[11px]">
                        Aplikasi ini hanya menggunakan data simulasi untuk keperluan akademik dan tidak menyimpan data maupun rekam medis pasien asli.
                    </p>
                </div>
            </div>

            <!-- Separator & Bantuan -->
            <div class="pt-5 mt-5 border-t border-[#E8ECEB] flex items-center justify-between text-xs text-[#2D3B39] font-semibold">
                <span>Perlu bantuan kredensial?</span>
                <span class="text-[#006A63] font-bold">Layanan Antrean v2.4</span>
            </div>
        </div>
    </div>

    <!-- Footer Halaman Bawah Luar Card -->
    <div class="w-full mt-4 px-2 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#2D3B39] font-semibold">
        <div>© 2026 JANTERA. Inisiatif Evaluasi Kardiovaskular Terpadu.</div>
        <div class="flex items-center gap-3 text-[#006A63]">
            <a href="#" class="hover:text-[#00B9AD] font-semibold transition-colors">Bantuan Teknis</a>
            <span class="text-[#3C4947]">•</span>
            <a href="#" class="hover:text-[#00B9AD] font-semibold transition-colors">Kebijakan Privasi</a>
            <span class="text-[#3C4947]">•</span>
            <a href="#" class="hover:text-[#00B9AD] font-semibold transition-colors">Panduan Sistem</a>
        </div>
    </div>
    <p class="mt-2 text-center text-[11px] text-[#2D3B39] font-medium">
        Prototipe akademik berbasis data publik dan simulasi.
    </p>
</div>

@push('scripts')
<script>
    function selectRole(role) {
        const btnPerawat = document.getElementById('btnRolePerawat');
        const btnAdmin = document.getElementById('btnRoleAdmin');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        if (role === 'perawat') {
            btnPerawat.className = "h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#00B9AD] bg-[#E6F7F4] text-[#006A63] font-bold text-xs transition duration-150 shadow-sm btn-hover-lift";
            btnAdmin.className = "h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#E8ECEB] bg-white text-[#3C4947] font-semibold text-xs hover:bg-[#E6F7F4] hover:text-[#006A63] hover:border-[#00B9AD] transition duration-150 btn-hover-lift";
            emailInput.placeholder = "contoh: sari.demo@jantera.local";
            emailInput.value = "sari.demo@jantera.local";
            passwordInput.value = "Perawat@Demo2026!";
        } else {
            btnAdmin.className = "h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#00B9AD] bg-[#E6F7F4] text-[#006A63] font-bold text-xs transition duration-150 shadow-sm btn-hover-lift";
            btnPerawat.className = "h-11 flex items-center justify-center gap-2 px-3 rounded-lg border border-[#E8ECEB] bg-white text-[#3C4947] font-semibold text-xs hover:bg-[#E6F7F4] hover:text-[#006A63] hover:border-[#00B9AD] transition duration-150 btn-hover-lift";
            emailInput.placeholder = "admin@jantera.local";
            emailInput.value = "admin@jantera.local";
            passwordInput.value = "Admin@Jantera2026!";
        }
    }

    function togglePasswordVisibility() {
        const pwd = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            eyeIcon.innerHTML = `
                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                <line x1="2" x2="22" y1="2" y2="22"/>
            `;
        } else {
            pwd.type = 'password';
            eyeIcon.innerHTML = `
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>
@endpush
@endsection
