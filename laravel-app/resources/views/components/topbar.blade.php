<!-- Component: Topbar JANTERA (Sticky Top 64px) -->
@php
    $currentUser = auth()->user();
    $userRole = $currentUser?->role ?? 'tamu';
    $userName = $currentUser?->name ?? 'Pengguna';

    // Buat 2 huruf inisial avatar
    $nameParts = explode(' ', trim($userName));
    $initials = count($nameParts) >= 2
        ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
        : strtoupper(substr($userName, 0, 2));

    // Breadcrumb dinamis
    $panelTitle = $userRole === 'admin' ? 'Administrasi' : 'Panel Perawat';
    $pageTitle = 'Dashboard';

    if (request()->routeIs('*dashboard*')) {
        $pageTitle = 'Dashboard';
    } elseif (request()->routeIs('*perawat.index*') || request()->routeIs('*perawat.create*') || request()->routeIs('*perawat.edit*')) {
        $pageTitle = 'Manajemen Akun Perawat';
    } elseif (request()->routeIs('*proses*')) {
        $pageTitle = 'Cari & Proses Antrean';
    } elseif (request()->routeIs('*hasil*')) {
        $pageTitle = 'Hasil Evaluasi Antrean';
    } elseif (request()->routeIs('*riwayat*')) {
        $pageTitle = 'Riwayat Antrean';
    } elseif (request()->routeIs('*statistik*')) {
        $pageTitle = 'Statistik Antrean';
    } elseif (request()->routeIs('*informasi-sistem*')) {
        $pageTitle = 'Informasi Sistem';
    } elseif (request()->routeIs('profile*')) {
        $pageTitle = 'Profil Pengguna';
    }
@endphp

<header class="sticky top-0 z-30 h-16 bg-white border-b border-[#E8ECEB] shadow-[0_1px_4px_rgba(0,0,0,0.03)] px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4 transition-all duration-200">
    <!-- Sisi Kiri: Tombol Toggle Sidebar (Semua Layar) & Breadcrumb -->
    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
        <!-- Tombol Toggle Sidebar (Tampil di Desktop, Tablet, & Mobile) -->
        <button type="button"
                id="sidebarToggleBtn"
                onclick="toggleSidebar()"
                aria-label="Buka atau Tutup Sidebar"
                aria-expanded="true"
                title="Buka / Tutup Menu Navigasi"
                class="inline-flex items-center justify-center p-2 rounded-lg text-[#006A63] hover:bg-[#E6F7F4] border border-[#E8ECEB] hover:border-[#00B9AD] transition focus:outline-none flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#006A63]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="3" rx="2"/>
                <path d="M9 3v18"/>
            </svg>
        </button>

        <!-- Breadcrumb / Judul Halaman -->
        <div class="flex items-center gap-1.5 sm:gap-2 text-sm font-sans truncate min-w-0">
            <span class="text-[#2D3B39] font-semibold hidden sm:inline truncate">{{ $panelTitle }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#00B9AD] flex-shrink-0 hidden sm:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
            <span class="font-bold text-[#0F1E1D] truncate">{{ $pageTitle }}</span>
        </div>
    </div>

    <!-- Sisi Kanan: Notifikasi, Profil Pengguna & Keluar -->
    <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
        <!-- Lonceng Notifikasi dengan Dropdown Popover -->
        <div class="relative">
            <button type="button"
                    id="notifToggleBtn"
                    onclick="toggleNotifDropdown()"
                    aria-label="Notifikasi"
                    class="relative p-2 rounded-lg text-[#2D3B39] hover:text-[#006A63] hover:bg-[#E6F7F4] border border-transparent hover:border-[#00B9AD] transition duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                </svg>
                <!-- Titik Notifikasi -->
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-[#00B9AD] ring-2 ring-white"></span>
            </button>

            <!-- Dropdown Popover Notifikasi (Aman di Mobile tanpa terpotong tepi layar) -->
            <div id="notifDropdown"
                 class="hidden fixed inset-x-4 top-[4.25rem] sm:inset-x-auto sm:top-auto sm:absolute sm:right-0 sm:mt-3 w-auto sm:w-96 bg-white rounded-xl border border-[#E8ECEB] shadow-lg z-50 text-left overflow-hidden divide-y divide-[#E8ECEB]">
                <!-- Header -->
                <div class="px-5 py-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-[#E6F7F4] text-[#006A63] flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-[#006A63]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-sm text-[#0F1E1D] leading-tight">Pemberitahuan Sistem</h4>
                            <span class="text-[11px] font-semibold text-[#006A63] uppercase tracking-wide block mt-0.5">JANTERA</span>
                        </div>
                    </div>
                    <button type="button"
                            onclick="toggleNotifDropdown()"
                            aria-label="Tutup Pemberitahuan"
                            class="w-8 h-8 rounded-lg text-[#2D3B39] hover:text-[#0F1E1D] hover:bg-[#F8FAFA] flex items-center justify-center text-xl font-bold leading-none transition flex-shrink-0">
                        &times;
                    </button>
                </div>

                <!-- Body -->
                <div class="px-5 py-4 space-y-3">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E6F7F4] text-[#006A63] text-xs font-bold border border-[#00B9AD]">
                        <span class="w-2 h-2 rounded-full bg-[#00B9AD]"></span>
                        <span>Status Layanan Lokal</span>
                    </div>
                    <p class="text-xs text-[#2D3B39] font-medium leading-relaxed">
                        Layanan evaluasi risiko dan pencatatan antrean JANTERA aktif pada lingkungan lokal. Seluruh data pasien yang ditampilkan merupakan data simulasi akademik.
                    </p>
                </div>

                <!-- Footer -->
                <div class="px-5 py-3 bg-[#F8FAFA] flex justify-end rounded-b-xl">
                    <button type="button"
                            onclick="toggleNotifDropdown()"
                            class="px-4 py-2 text-xs font-bold rounded-lg bg-[#00B9AD] hover:bg-[#008F85] text-white shadow-sm transition duration-150">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>

        <!-- Garis Pemisah Vertikal -->
        <div class="h-6 w-px bg-[#E8ECEB]"></div>

        <!-- Identitas Pengguna Login -->
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 sm:gap-3 group transition">
            <!-- Avatar Bulat Inisial -->
            <div class="w-9 h-9 rounded-full bg-[#E0F7F5] text-[#006A63] flex items-center justify-center font-bold text-xs tracking-wider shadow-sm select-none border border-[#00B9AD] flex-shrink-0">
                {{ $initials }}
            </div>

            <!-- Nama User -->
            <span class="hidden md:inline font-semibold text-sm text-[#0F1E1D] font-sans group-hover:text-[#006A63] transition truncate max-w-[140px]">
                {{ $userName }}
            </span>

            <!-- Badge Role -->
            <span class="hidden sm:inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize select-none flex-shrink-0 {{ $userRole === 'admin' ? 'bg-[#EDE9FE] border border-[#C4B5FD] text-[#5B21B6]' : 'bg-[#E0F2FE] border border-[#7DD3FC] text-[#075985]' }}">
                {{ $userRole }}
            </span>
        </a>
    </div>
</header>

<script>
    function toggleNotifDropdown() {
        const dropdown = document.getElementById('notifDropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(event) {
        const toggleBtn = document.getElementById('notifToggleBtn');
        const dropdown = document.getElementById('notifDropdown');
        if (toggleBtn && dropdown && !toggleBtn.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
