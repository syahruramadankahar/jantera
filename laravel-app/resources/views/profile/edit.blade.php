@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
@php
    $user = auth()->user();
    $nameParts = explode(' ', trim($user->name));
    $initials = count($nameParts) >= 2
        ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
        : strtoupper(substr($user->name, 0, 2));
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-[-0.6px] text-[#0F1E1D]">Profil Pengguna</h1>
            <p class="text-[13px] sm:text-sm text-[#2D3B39] mt-1 font-normal">
                Kelola informasi pribadi dan kredensial keamanan akun Anda di sistem JANTERA.
            </p>
        </div>
        <div class="inline-flex items-center whitespace-nowrap gap-2 px-3.5 py-1.5 rounded-full bg-[#DCFCE7] border border-[#86EFAC] text-[#166534] text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-[#15803D] animate-pulse"></span>
            <span>Sesi Terautentikasi</span>
        </div>
    </div>

    <!-- Grid Profil -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Kolom Kiri: Kartu Identitas Profil -->
        <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] flex flex-col items-center text-center relative overflow-hidden card-interactive">
            <div class="w-full h-1.5 bg-[#00B9AD] absolute top-0 left-0"></div>

            <!-- Avatar Besar -->
            <div class="relative mt-2">
                <div class="w-24 h-24 rounded-2xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center font-bold text-3xl shadow-sm border border-[#00B9AD]/30">
                    {{ $initials }}
                </div>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-[#00B9AD] text-white flex items-center justify-center ring-2 ring-white shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>

            <!-- Nama & Role -->
            <h2 class="font-bold text-lg text-[#0F1E1D] mt-4">{{ $user->name }}</h2>
            <div class="mt-1.5">
                <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-[#EDE9FE] border border-[#C4B5FD] text-[#5B21B6]' : 'bg-[#E0F2FE] border border-[#7DD3FC] text-[#075985]' }}">
                    {{ $user->role === 'admin' ? 'Administrator Sistem' : 'Perawat Poli Jantung' }}
                </span>
            </div>
            <div class="mt-2.5 inline-flex items-center whitespace-nowrap gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#DCFCE7] border border-[#86EFAC] text-[#166534]">
                <span class="w-2 h-2 rounded-full bg-[#15803D]"></span>
                <span>Akun Aktif</span>
            </div>

            <!-- Divider -->
            <div class="w-full border-t border-[#E8ECEB] my-5"></div>

            <!-- Informasi Tambahan -->
            <div class="w-full space-y-4 text-left text-xs">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#E6F7F4] text-[#006A63] flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-[#3C4947] uppercase tracking-[0.55px]">BERGABUNG SEJAK</div>
                        <div class="font-bold text-[#0F1E1D] mt-0.5">{{ $user->created_at ? $user->created_at->translatedFormat('F Y') : 'Januari 2026' }}</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#E6F7F4] text-[#006A63] flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-[#3C4947] uppercase tracking-[0.55px]">STATUS HAK AKSES</div>
                        <div class="font-bold text-[#0F1E1D] mt-0.5">
                            {{ $user->role === 'admin' ? 'Akses Penuh Manajemen & Audit' : 'Entri & Verifikasi Data Antrean' }}
                        </div>
                    </div>
                </div>
            </div>

            @if($user->role === 'perawat')
                <!-- Banner Counter (Khusus Perawat) -->
                <div class="w-full mt-6 p-4 rounded-xl bg-[#E6F7F4] border border-[#00B9AD]/30 text-center">
                    <div class="text-3xl font-bold tracking-[-0.64px] text-[#006A63]">
                        {{ $user->examinations()->count() }}
                    </div>
                    <div class="text-[11px] text-[#006A63] font-bold mt-0.5 uppercase tracking-[0.55px]">
                        Pasien Dievaluasi
                    </div>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Form Data Pribadi & Keamanan -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Kartu 1: Informasi Akun -->
            <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] card-interactive">
                <div>
                    <h2 class="font-bold text-base sm:text-lg text-[#0F1E1D]">Informasi Akun</h2>
                    <p class="text-[13px] text-[#2D3B39] mt-0.5 font-normal">
                        Informasi identitas operasional di sistem penapisan antrean JANTERA.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full pl-10 pr-4 h-11 bg-[#F8FAFA] border @error('name') border-[#BA1A1A] @else border-[#E8ECEB] @enderror rounded-lg text-sm font-medium text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD]/25 focus:border-[#00B9AD] outline-none">
                        </div>
                        @error('name')
                            <p class="text-xs text-[#BA1A1A] mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="profile_email" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Email Terdaftar</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#006A63]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input type="email" id="profile_email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full pl-10 pr-4 h-11 bg-[#F8FAFA] border @error('email') border-[#BA1A1A] @else border-[#E8ECEB] @enderror rounded-lg text-sm font-mono text-[#0F1E1D] font-medium focus:bg-white focus:ring-2 focus:ring-[#00B9AD]/25 focus:border-[#00B9AD] outline-none">
                            </div>
                            @error('email')
                                <p class="text-xs text-[#BA1A1A] mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-[#0F1E1D]">ID Petugas</label>
                                <span class="text-[10px] font-bold text-[#006A63] bg-[#E6F7F4] px-2 py-0.5 rounded-full">Terkunci</span>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2D3B39]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="14" x="3" y="5" rx="2"/><path d="M7 15h4M15 15h2M7 11h2M13 11h4"/></svg>
                                </div>
                                <input type="text" value="{{ $user->role === 'admin' ? 'ADM' : 'PRW' }}-2026-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}" readonly
                                       class="w-full pl-10 pr-4 h-11 bg-[#F8FAFA] border border-[#E8ECEB] rounded-lg text-sm font-mono text-[#0F1E1D] font-semibold cursor-not-allowed">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 h-10 rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kartu 2: Keamanan Akun (Ganti Password) -->
            <div class="bg-white rounded-xl border border-[#E8ECEB] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.04)] card-interactive">
                <div>
                    <h2 class="font-bold text-base sm:text-lg text-[#0F1E1D]">Keamanan Akun</h2>
                    <p class="text-[13px] text-[#2D3B39] mt-0.5 font-normal">
                        Perbarui kata sandi Anda secara berkala untuk menjaga kerahasiaan hak akses.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="current_password" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Kata Sandi Saat Ini *</label>
                            <input type="password" id="current_password" name="current_password" placeholder="••••••••••••" required
                                   class="w-full px-4 h-11 bg-[#F8FAFA] border @error('current_password') border-[#DC2626] @else border-[#E8ECEB] @enderror rounded-lg text-sm text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD]/25 focus:border-[#00B9AD] outline-none">
                            @error('current_password')
                                <p class="text-xs text-[#DC2626] mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Kata Sandi Baru *</label>
                            <input type="password" id="new_password" name="password" placeholder="Minimal 8 karakter" required minlength="8"
                                   class="w-full px-4 h-11 bg-[#F8FAFA] border @error('password') border-[#DC2626] @else border-[#E8ECEB] @enderror rounded-lg text-sm text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD]/25 focus:border-[#00B9AD] outline-none">
                            @error('password')
                                <p class="text-xs text-[#DC2626] mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Konfirmasi Kata Sandi Baru *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi baru" required minlength="8"
                                   class="w-full px-4 h-11 bg-[#F8FAFA] border @error('password_confirmation') border-[#DC2626] @else border-[#E8ECEB] @enderror rounded-lg text-sm text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD]/25 focus:border-[#00B9AD] outline-none">
                            @error('password_confirmation')
                                <p class="text-xs text-[#DC2626] mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 text-xs text-[#2D3B39] font-medium">
                        <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span>Minimal 8 karakter kombinasi huruf dan angka.</span>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 h-10 rounded-lg bg-white border border-[#00B9AD] hover:bg-[#E6F7F4] text-[#006A63] font-bold text-xs shadow-sm transition duration-150 btn-hover-lift">
                            <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
