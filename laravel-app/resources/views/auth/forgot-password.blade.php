@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="w-full max-w-[1024px] flex flex-col items-center">
    <!-- Container Split-Screen Simetris & Modern (12 Kolom Grid) -->
    <div class="w-full bg-white rounded-2xl shadow-[0_4px_24px_rgba(0,106,99,0.08)] border border-[#E8ECEB] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- KOLOM KIRI: Branding & Informasi Pemulihan (lg:col-span-5) -->
        <div class="lg:col-span-5 bg-[#00B9AD] text-white p-6 sm:p-8 lg:p-10 flex flex-col justify-between relative overflow-hidden"
             style="background: linear-gradient(153.07deg, #00B9AD 0%, #008F85 100%);">
            <div>
                <!-- Header Logo JANTERA -->
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white text-[#00B9AD] flex items-center justify-center shadow-sm flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-poppins font-bold text-xl tracking-wide text-white block">JANTERA</span>
                        <span class="text-xs text-white font-semibold">Pemulihan Kata Sandi</span>
                    </div>
                </div>

                <div class="mt-8">
                    <h1 class="font-poppins font-bold text-2xl text-white leading-snug">
                        Pemulihan Akun Operasional
                    </h1>
                    <p class="text-xs lg:text-sm text-white mt-3 leading-relaxed font-normal">
                        Atur ulang kata sandi akun perawat atau administrator untuk mengakses kembali layanan antrean poli jantung.
                    </p>
                </div>

                <!-- 3 Poin Keamanan -->
                <div class="mt-8 space-y-3.5 text-xs text-white">
                    <div class="flex items-center gap-2.5 font-semibold">
                        <span class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-xs flex-shrink-0">✓</span>
                        <span>Validasi langsung email terdaftar</span>
                    </div>
                    <div class="flex items-center gap-2.5 font-semibold">
                        <span class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-xs flex-shrink-0">✓</span>
                        <span>Enkripsi kata sandi standar Bcrypt</span>
                    </div>
                    <div class="flex items-center gap-2.5 font-semibold">
                        <span class="w-5 h-5 rounded-md bg-white text-[#006A63] flex items-center justify-center font-bold text-xs flex-shrink-0">✓</span>
                        <span>Perubahan sandi tercatat di audit log</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 mt-8 border-t border-white/25 text-xs text-white font-semibold">
                <span>Sistem Informasi RS • Keamanan Kredensial</span>
            </div>
        </div>

        <!-- KOLOM KANAN: Form Reset Kata Sandi Langsung (lg:col-span-7) -->
        <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center bg-white">
            <div>
                <div>
                    <h2 class="font-poppins font-bold text-2xl text-[#0F1E1D]">Atur Ulang Kata Sandi</h2>
                    <p class="text-xs sm:text-sm text-[#3C4947] font-medium mt-1">
                        Verifikasi alamat email dan kata sandi saat ini untuk memperbarui kata sandi Anda. Jika benar-benar lupa kata sandi lama, silakan hubungi Administrator melalui menu Manajemen Akun.
                    </p>
                </div>

                <!-- Alert Error Validasi -->
                @if ($errors->any())
                    <div class="mt-4 p-3.5 rounded-lg bg-[#FFDAD6]/50 border border-[#BA1A1A]/30 text-xs text-[#BA1A1A] font-semibold space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#BA1A1A]"></span>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                    @csrf

                    <!-- Input Email Terdaftar -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">
                            Alamat Email Terdaftar
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="contoh: sari.demo@jantera.local"
                                   class="h-11 w-full pl-10 pr-4 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] outline-none transition">
                        </div>
                    </div>

                    <!-- Input Kata Sandi Saat Ini (Wajib Verifikasi) -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">
                            Kata Sandi Saat Ini
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   required
                                   placeholder="Masukkan kata sandi saat ini"
                                   class="h-11 w-full pl-10 pr-4 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] outline-none transition">
                        </div>
                    </div>

                    <!-- Input Kata Sandi Baru -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">
                            Kata Sandi Baru (Min. 8 Karakter)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   placeholder="Masukkan kata sandi baru"
                                   class="h-11 w-full pl-10 pr-4 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] outline-none transition">
                        </div>
                    </div>

                    <!-- Input Konfirmasi Kata Sandi Baru -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">
                            Ulangi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   placeholder="Ketik ulang kata sandi baru"
                                   class="h-11 w-full pl-10 pr-4 bg-[#F8FAFA] border border-[#E8ECEB] focus:bg-white focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 rounded-lg text-sm text-[#0F1E1D] font-medium placeholder-[#4A5B59] outline-none transition">
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit"
                            class="w-full h-11 mt-2 bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-sm rounded-lg flex items-center justify-center gap-2 shadow-sm transition duration-150 btn-hover-lift">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan & Perbarui Kata Sandi</span>
                    </button>
                </form>
            </div>

            <!-- Tombol Kembali ke Login -->
            <div class="pt-6 mt-6 border-t border-[#E8ECEB] text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#006A63] hover:text-[#00B9AD] transition">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
