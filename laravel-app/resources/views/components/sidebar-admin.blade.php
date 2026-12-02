<!-- Component: Sidebar Admin JANTERA (Desktop Fixed 250px / Mobile Drawer) -->
<aside id="mainSidebar"
       class="fixed inset-y-0 left-0 z-50 w-[250px] bg-white text-[#0F1E1D] border-r border-[#E8ECEB] flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out select-none shadow-[0_1px_8px_rgba(0,0,0,0.03)] overflow-y-auto">
    <div>
        <!-- Logo Header (Tinggi 64px seragam dengan Topbar) -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-[#E8ECEB] shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#00B9AD] flex items-center justify-center text-white flex-shrink-0 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                        <path d="M12 5v14"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-[16px] text-[#0F1E1D] leading-tight tracking-tight">JANTERA</div>
                    <div class="text-[11px] text-[#006A63] font-semibold leading-tight">Panel Administrator</div>
                </div>
            </div>

            <!-- Tombol Tutup Mobile (Hanya tampil di layar < 1024px) -->
            <button type="button"
                    onclick="closeMobileSidebar()"
                    aria-label="Tutup Menu"
                    class="lg:hidden p-1.5 rounded-lg text-[#3C4947] hover:bg-[#E6F7F4] hover:text-[#006A63] text-xl font-bold flex items-center justify-center">
                &times;
            </button>
        </div>

        <!-- Section Navigasi -->
        <div class="px-3 pt-6">
            <div class="px-3 mb-2 text-[11px] font-bold text-[#2D3B39] tracking-[0.55px] uppercase">
                NAVIGASI ADMIN
            </div>

            <nav class="space-y-1">
                <!-- 1. Dashboard -->
                @php $isDashboard = request()->routeIs('admin.dashboard'); @endphp
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isDashboard ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isDashboard ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1"/>
                        <rect width="7" height="5" x="14" y="3" rx="1"/>
                        <rect width="7" height="9" x="14" y="12" rx="1"/>
                        <rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Manajemen Akun Perawat -->
                @php $isPerawat = request()->routeIs('admin.perawat*'); @endphp
                <a href="{{ route('admin.perawat.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isPerawat ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isPerawat ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Manajemen Akun Perawat</span>
                </a>

                <!-- 3. Statistik Antrean -->
                @php $isStatistik = request()->routeIs('admin.statistik'); @endphp
                <a href="{{ route('admin.statistik') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isStatistik ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isStatistik ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="20" x2="12" y2="10"/>
                        <line x1="18" y1="20" x2="18" y2="4"/>
                        <line x1="6" y1="20" x2="6" y2="16"/>
                    </svg>
                    <span>Statistik Antrean</span>
                </a>

                <!-- 4. Riwayat Antrean -->
                @php $isRiwayat = request()->routeIs('admin.antrean.riwayat*'); @endphp
                <a href="{{ route('admin.antrean.riwayat') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isRiwayat ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isRiwayat ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Riwayat Antrean</span>
                </a>

                <!-- 5. Informasi Sistem -->
                @php $isSystemInfo = request()->routeIs('admin.informasi-sistem'); @endphp
                <a href="{{ route('admin.informasi-sistem') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isSystemInfo ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isSystemInfo ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <span>Informasi Sistem</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Footer Sidebar: Profil & Logout -->
    <div class="border-t border-[#E8ECEB] p-3 space-y-1 shrink-0">
        <!-- Profil Link -->
        @php $isProfile = request()->routeIs('profile*'); @endphp
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition duration-150 {{ $isProfile ? 'bg-[#E6F7F4] text-[#006A63] font-bold' : 'text-[#2D3B39] hover:bg-[#F8FAFA] hover:text-[#006A63] font-medium' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 {{ $isProfile ? 'text-[#00B9AD]' : 'text-[#3C4947]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span>Profil</span>
        </a>

        <!-- Tombol Keluar (POST) -->
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 text-sm font-bold rounded-xl text-[#B91C1C] hover:bg-[#FEE2E2] transition duration-150 text-left">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0 text-[#BA1A1A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
