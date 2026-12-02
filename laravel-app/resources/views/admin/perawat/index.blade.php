@extends('layouts.app')

@section('title', 'Manajemen Akun Perawat')

@section('content')
<div class="space-y-6">

    <!-- Header & Tombol Tambah Perawat -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-2xl text-[#0F1E1D]">Manajemen Akun Perawat</h1>
            <p class="text-sm text-[#3C4947] mt-1 font-medium max-w-3xl">
                Kelola akun dan hak akses perawat yang bertugas memproses antrean di Poli Jantung. Admin dapat membuat, memperbarui, menonaktifkan, atau menghapus akun perawat.
            </p>
        </div>
        <div>
            <button type="button"
                    onclick="openCreateModal()"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white text-xs font-bold shadow-sm transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Akun Perawat</span>
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-[#FEE2E2] border border-[#FCA5A5] border-l-4 border-l-[#DC2626] text-xs text-[#991B1B] space-y-1 shadow-sm">
            <div class="font-bold text-sm">Validasi Data Akun Perawat Gagal</div>
            <ul class="list-disc list-inside space-y-0.5 font-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 3 Kartu Ringkasan Metrik Akun -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- 1. Total Akun (Netral Primer) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#00B9AD] p-5 shadow-sm flex items-start justify-between card-interactive">
            <div>
                <span class="text-[11px] font-bold text-[#2D3B39] tracking-wider uppercase">TOTAL AKUN PERAWAT</span>
                <div class="text-3xl font-extrabold text-[#0F1E1D] mt-2">{{ $totalNurses }} <span class="text-sm font-normal text-[#2D3B39]">personel</span></div>
                <div class="text-[11px] text-[#2D3B39] mt-1 font-medium">Seluruh akun terdaftar di sistem JANTERA</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#E0F7F5] text-[#006A63] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- 2. Akun Aktif (Hijau Sukses) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#15803D] p-5 shadow-sm flex items-start justify-between card-interactive">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold text-[#166534] tracking-wider uppercase">AKUN AKTIF</span>
                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2 py-0.5 text-[10px] bg-[#DCFCE7] border border-[#86EFAC] text-[#166534]">Siap Pakai</span>
                </div>
                <div class="text-3xl font-extrabold text-[#14532D] mt-2">{{ $activeNurses }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-1 font-medium">Dapat digunakan login & memproses antrean pasien</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>

        <!-- 3. Akun Nonaktif (Merah Tegas) -->
        <div class="bg-white rounded-2xl border border-[#E8ECEB] border-l-4 border-[#DC2626] p-5 shadow-sm flex items-start justify-between card-interactive">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold text-[#B91C1C] tracking-wider uppercase">AKUN NONAKTIF</span>
                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2 py-0.5 text-[10px] bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B]">Dinonaktifkan</span>
                </div>
                <div class="text-3xl font-extrabold text-[#991B1B] mt-2">{{ $inactiveNurses }}</div>
                <div class="text-[11px] text-[#2D3B39] mt-1 font-medium">Akses sementara dinonaktifkan oleh administrator</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#FEE2E2] text-[#B91C1C] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian Perawat -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.perawat.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#2D3B39]">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama, email, atau ID perawat di server..."
                       class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition duration-150">
            </div>

            <div class="w-full sm:w-auto">
                <select name="status"
                        onchange="this.form.submit()"
                        class="w-full sm:w-auto px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-bold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] outline-none">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status ({{ $totalNurses }})</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Hanya Aktif ({{ $activeNurses }})</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif ({{ $inactiveNurses }})</option>
                </select>
            </div>

            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#00B9AD] hover:bg-[#008F85] text-white rounded-xl text-xs font-bold transition duration-150 shadow-sm btn-hover-lift">
                Filter
            </button>

            <a href="{{ route('admin.perawat.index') }}"
               title="Reset Filter"
               class="inline-flex items-center justify-center p-2.5 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] hover:bg-[#F8FAFA] transition duration-150 btn-hover-lift">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </a>
        </form>
    </div>

    <!-- Tabel Daftar Akun Perawat -->
    <div class="bg-white rounded-2xl border border-[#E8ECEB] shadow-sm overflow-hidden">
        <!-- Table Toolbar with Live Instant Filter -->
        <div class="p-4 sm:p-5 border-b border-[#E8ECEB] bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="font-bold text-base text-[#0F1E1D]">Daftar Personel Perawat</h2>
                <span class="inline-flex items-center gap-1.5 text-xs text-[#006A63] bg-[#E6F7F4] px-3 py-1 rounded-full font-bold border border-[#00B9AD]/30">
                    <span class="w-2 h-2 rounded-full bg-[#00B9AD] animate-pulse"></span>
                    <span>Poli Jantung JANTERA</span>
                </span>
            </div>

            <!-- Live Client-side Instant Filter Box -->
            <div class="relative w-full sm:w-64">
                <input type="text"
                       id="adminNurseTableFilter"
                       placeholder="Filter instan baris tabel..."
                       class="w-full pl-8 pr-3 py-1.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] placeholder-[#4A5B59] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none transition">
                <svg class="w-3.5 h-3.5 text-[#2D3B39] absolute left-2.5 top-2 pointer-events-none flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#E8ECEB] text-[#3C4947] uppercase font-bold tracking-wider bg-[#E6F7F4] text-[11px]">
                        <th class="py-3.5 px-5">Pengguna</th>
                        <th class="py-3.5 px-5">Email Terdaftar</th>
                        <th class="py-3.5 px-5">Role</th>
                        <th class="py-3.5 px-5">Status Akun</th>
                        <th class="py-3.5 px-5">Tanggal Dibuat</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="adminNurseTableBody" class="divide-y divide-[#E8ECEB] font-medium text-[#0F1E1D]">
                    @forelse($nurses as $nurse)
                        @php
                            $parts = explode(' ', trim($nurse->name));
                            $initials = count($parts) >= 2
                                ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
                                : strtoupper(substr($nurse->name, 0, 2));
                        @endphp
                        <tr class="hover:bg-[#F8FAFA] transition duration-150">
                            <!-- Pengguna & Inisial -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#E6F7F4] text-[#006A63] border border-[#00B9AD]/30 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-[#0F1E1D]">{{ $nurse->name }}</div>
                                        <div class="font-mono text-[11px] text-[#006A63] font-semibold">ID: PRW-2026-{{ str_pad($nurse->id, 3, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="py-4 px-5 text-[#0F1E1D] font-mono font-semibold">
                                {{ $nurse->email }}
                            </td>

                            <!-- Role -->
                            <td class="py-4 px-5">
                                <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold px-2.5 py-1 text-[11px] bg-[#E0F2FE] border border-[#7DD3FC] text-[#075985] capitalize">
                                    {{ $nurse->role }}
                                </span>
                            </td>

                            <!-- Status Akun -->
                            <td class="py-4 px-5">
                                @if($nurse->is_active)
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-2.5 py-1 text-[11px] bg-[#DCFCE7] border border-[#86EFAC] text-[#166534]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#15803D]"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full font-semibold gap-1.5 px-2.5 py-1 text-[11px] bg-[#FEE2E2] border border-[#FCA5A5] text-[#991B1B]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Tanggal Dibuat -->
                            <td class="py-4 px-5 text-[#3C4947] font-mono text-[11px] font-semibold">
                                {{ $nurse->created_at ? $nurse->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                            onclick='openEditModal(@json($nurse))'
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#00B9AD] text-[#006A63] hover:bg-[#E6F7F4] text-xs font-bold transition duration-150 btn-hover-lift">
                                        <svg class="w-3.5 h-3.5 text-[#00B9AD] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Form Toggle Status -->
                                    <form method="POST" action="{{ route('admin.perawat.toggle-status', $nurse->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($nurse->is_active)
                                            <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menonaktifkan akun perawat ini? Akun tidak akan bisa login ke aplikasi.')"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#F57C00] text-[#C65102] hover:bg-[#FFF3E0] text-xs font-bold transition duration-150 btn-hover-lift">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                <span>Nonaktifkan</span>
                                            </button>
                                        @else
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#2E7D32] text-[#2E7D32] hover:bg-[#E8F5E9] text-xs font-bold transition duration-150 btn-hover-lift">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>Aktifkan</span>
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Tombol Hapus Akun Perawat -->
                                    <button type="button"
                                            onclick='openDeleteModal({{ $nurse->id }}, @json($nurse->name), @json($nurse->email))'
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#BA1A1A]/40 text-[#BA1A1A] hover:bg-[#FFDAD6]/40 text-xs font-bold transition duration-150 btn-hover-lift">
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-xs text-[#3C4947] font-bold">
                                Tidak ada data perawat yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3.5 border-t border-[#E8ECEB] bg-white">
            {{ $nurses->links() }}
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL TAMBAH AKUN PERAWAT                                                 -->
    <!-- ========================================================================= -->
    <div id="createModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 max-w-lg w-[95%] sm:w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#E8ECEB] space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-[#E8ECEB]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center border border-[#00B9AD]/30">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-base text-[#0F1E1D]">Tambah Akun Perawat Baru</h2>
                        <p class="text-xs text-[#3C4947] font-medium">Berikan hak akses akun perawat Poli Jantung</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateModal()" class="w-8 h-8 rounded-full bg-[#F8FAFA] hover:bg-[#E8ECEB] text-[#3C4947] flex items-center justify-center text-lg font-bold transition">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('admin.perawat.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Nama Lengkap Perawat *</label>
                    <input type="text" name="name" required placeholder="Contoh: Ns. Dian Permata, S.Kep"
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Alamat Email *</label>
                    <input type="email" name="email" required placeholder="Contoh: dian.perawat@jantera.local"
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Kata Sandi Awal *</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="create_is_active" name="is_active" value="1" checked
                           class="w-4 h-4 accent-[#00B9AD] border border-[#E8ECEB] rounded focus:ring-[#00B9AD]">
                    <label for="create_is_active" class="text-xs font-bold text-[#0F1E1D]">Aktifkan akun sekarang</label>
                </div>

                <div class="pt-4 border-t border-[#E8ECEB] flex items-center justify-end gap-3">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] font-bold text-xs hover:bg-[#F8FAFA] btn-hover-lift">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm btn-hover-lift">
                        Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL EDIT AKUN PERAWAT                                                   -->
    <!-- ========================================================================= -->
    <div id="editModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 max-w-lg w-[95%] sm:w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#E8ECEB] space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-[#E8ECEB]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F7F4] text-[#006A63] flex items-center justify-center border border-[#00B9AD]/30">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-base text-[#0F1E1D]">Edit Akun Perawat</h2>
                        <p class="text-xs text-[#3C4947] font-medium">Perbarui profil dan kata sandi perawat</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-[#F8FAFA] hover:bg-[#E8ECEB] text-[#3C4947] flex items-center justify-center text-lg font-bold transition">
                    &times;
                </button>
            </div>

            <form id="editForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Nama Lengkap Perawat *</label>
                    <input type="text" id="edit_name" name="name" required
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Alamat Email *</label>
                    <input type="email" id="edit_email" name="email" required
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0F1E1D] mb-1.5">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah kata sandi"
                           class="w-full px-4 py-2.5 bg-[#F8FAFA] border border-[#E8ECEB] rounded-xl text-xs font-semibold text-[#0F1E1D] focus:bg-white focus:ring-2 focus:ring-[#00B9AD] focus:border-transparent outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="edit_is_active" name="is_active" value="1"
                           class="w-4 h-4 accent-[#00B9AD] border border-[#E8ECEB] rounded focus:ring-[#00B9AD]">
                    <label for="edit_is_active" class="text-xs font-bold text-[#0F1E1D]">Status Akun Aktif</label>
                </div>

                <div class="pt-4 border-t border-[#E8ECEB] flex items-center justify-end gap-3">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] font-bold text-xs hover:bg-[#F8FAFA] btn-hover-lift">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#00B9AD] hover:bg-[#008F85] text-white font-bold text-xs shadow-sm btn-hover-lift">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL KONFIRMASI HAPUS AKUN PERAWAT                                      -->
    <!-- ========================================================================= -->
    <div id="deleteModal" class="fixed inset-0 z-50 bg-slate-900/50 hidden flex items-center justify-center p-3 sm:p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl p-5 sm:p-6 lg:p-8 max-w-md w-[95%] sm:w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-[#BA1A1A]/30 space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-[#FFDAD6] text-[#BA1A1A] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-base text-[#0F1E1D]">Hapus Akun Perawat?</h2>
                    <p class="text-xs text-[#3C4947] font-medium">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#FFDAD6]/30 border border-[#BA1A1A]/30 text-xs text-[#BA1A1A] leading-relaxed font-semibold">
                Anda akan menghapus akun perawat:
                <div class="mt-2 font-bold text-sm text-[#0F1E1D]" id="deleteNurseName">-</div>
                <div class="font-mono text-xs text-[#006A63]" id="deleteNurseEmail">-</div>
                <div class="mt-3 text-[11px] text-[#3C4947] border-t border-[#BA1A1A]/20 pt-2 font-medium">
                    ✓ <strong>Keamanan Data:</strong> Seluruh riwayat pemeriksaan klinis dan tiket antrean yang pernah diproses oleh perawat ini <strong>tetap tersimpan aman</strong> di dalam database sistem.
                </div>
            </div>

            <form id="deleteForm" method="POST" action="" class="flex items-center justify-end gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 rounded-xl border border-[#E8ECEB] bg-white text-[#3C4947] font-bold text-xs hover:bg-[#F8FAFA] btn-hover-lift">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#BA1A1A] hover:bg-red-800 text-white font-bold text-xs shadow-sm transition btn-hover-lift">
                    Ya, Hapus Akun
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    function openEditModal(nurse) {
        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editForm').action = `{{ url('/admin/perawat') }}/${nurse.id}`;
        document.getElementById('edit_name').value = nurse.name;
        document.getElementById('edit_email').value = nurse.email;
        document.getElementById('edit_is_active').checked = (nurse.is_active == 1);
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    function openDeleteModal(id, name, email) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteForm').action = `{{ url('/admin/perawat') }}/${id}`;
        document.getElementById('deleteNurseName').innerText = name;
        document.getElementById('deleteNurseEmail').innerText = email;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Client-side Instant Filter & Query Param Modal Support
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        if (params.get('open_modal') === 'create') {
            openCreateModal();
        }
        const editId = params.get('edit_id');
        if (editId) {
            fetch(`{{ url('/admin/perawat') }}/${encodeURIComponent(editId)}/edit`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(res => res.ok ? res.json() : null)
                .then(nurse => {
                    if (nurse && nurse.id) openEditModal(nurse);
                })
                .catch(() => {});
        }

        const filterInput = document.getElementById('adminNurseTableFilter');
        const tableBody = document.getElementById('adminNurseTableBody');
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
