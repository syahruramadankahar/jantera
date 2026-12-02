<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JANTERA') - Evaluasi Risiko Antrean</title>

    <!-- Google Fonts: Plus Jakarta Sans & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Play CDN & Custom Theme Tokens) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jantera: {
                            primary: '#00B9AD',
                            'primary-hover': '#008F85',
                            teal: '#00B9AD',
                            'teal-dark': '#006A63',
                            'teal-darkest': '#006B5E',
                            'teal-light': '#E6F7F4',
                            'mint-soft': '#E0F1EF',
                            'bg-light': '#ECFDFA',
                            'bg-surface': '#F8FAFA',
                            'text-main': '#0F1E1D',
                            'text-header': '#0F1E1D',
                            'text-muted': '#2D3B39',
                            'text-secondary': '#3C4947',
                            border: '#E8ECEB',
                            'border-teal': '#CBD5D3',
                            danger: '#DC2626',
                            'danger-bg': '#FEE2E2',
                            'warning-bg': '#FFF7ED',
                            'warning-border': '#EA580C',
                            'warning-text': '#9A3412',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        poppins: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"Liberation Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --jantera-primary: #00B9AD;
            --jantera-dark: #006A63;
            --jantera-text: #0F1E1D;
            --jantera-muted: #3C4947;
            --jantera-border: #E8ECEB;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #0F1E1D;
            background-color: #ECFDFA;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-size: 14px;
            line-height: 1.5;
        }

        h1, h2, h3, h4, h5, h6, .font-poppins {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            color: #0F1E1D;
            letter-spacing: -0.02em;
        }

        .font-mono, code, pre {
            font-family: 'Liberation Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        /* SVG Crisp Rendering */
        svg {
            shape-rendering: geometricPrecision;
            flex-shrink: 0;
        }

        /* Interactive Transitions */
        button, a, input, select, textarea {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Card Interactive Hover */
        .card-interactive {
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .card-interactive:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px -4px rgba(0, 106, 99, 0.08), 0 2px 6px -2px rgba(0, 0, 0, 0.04);
            border-color: rgba(0, 185, 173, 0.45);
        }

        /* Tombol Interaktif */
        .btn-hover-lift:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 106, 99, 0.14);
        }
        .btn-hover-lift:active {
            transform: translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #ECFDFA;
        }
        ::-webkit-scrollbar-thumb {
            background: #94A8A4;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #00B9AD;
        }

        /* Toast Animation */
        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .toast-slide-in {
            animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Desktop Sidebar Collapsible State (Smooth & Tanpa FOUC) */
        @media (min-width: 1024px) {
            html[data-sidebar-collapsed="true"] #mainSidebar {
                transform: translateX(-100%) !important;
            }
            html[data-sidebar-collapsed="true"] #mainContentWrapper {
                padding-left: 0 !important;
            }
        }
    </style>

    <script>
        (function () {
            try {
                if (localStorage.getItem('jantera_sidebar_collapsed') === 'true') {
                    document.documentElement.setAttribute('data-sidebar-collapsed', 'true');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body class="bg-[#ECFDFA] text-[#0F1E1D] antialiased selection:bg-[#00B9AD] selection:text-white overflow-x-hidden">
    @include('components.page-loader')

    <!-- Floating Toast Notification Container (Top-Right) -->
    <div id="toastContainer" class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-5 sm:right-5 z-50 flex flex-col gap-3 sm:max-w-md sm:w-full pointer-events-none">
        @if(session('success'))
            <div class="pointer-events-auto toast-slide-in bg-white border border-[#00B9AD]/40 border-l-4 border-l-[#00B9AD] rounded-xl p-4 shadow-md flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-[#E8F5E9] text-[#2E7D32] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1 pr-2">
                    <div class="font-bold text-sm text-[#0F1E1D]">Berhasil!</div>
                    <div class="text-xs text-[#2D3B39] font-medium mt-0.5 leading-relaxed">{{ session('success') }}</div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#2D3B39] hover:text-[#0F1E1D] text-xl font-bold p-1 leading-none">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="pointer-events-auto toast-slide-in bg-white border border-[#FCA5A5] border-l-4 border-l-[#DC2626] rounded-xl p-4 shadow-md flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-[#FEE2E2] text-[#B91C1C] flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#B91C1C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="flex-1 pr-2">
                    <div class="font-bold text-sm text-[#991B1B]">Peringatan Sistem</div>
                    <div class="text-xs text-[#0F1E1D] font-medium mt-0.5 leading-relaxed">{{ session('error') }}</div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-[#2D3B39] hover:text-[#DC2626] text-xl font-bold p-1 leading-none">&times;</button>
            </div>
        @endif
    </div>

    <!-- Backdrop untuk Mobile Sidebar Drawer -->
    <div id="sidebarBackdrop" onclick="closeMobileSidebar()" class="fixed inset-0 z-40 bg-black/40 hidden lg:hidden"></div>

    <!-- App Shell Container: Terkunci Rapi & Responsif -->
    <div class="min-h-screen bg-[#ECFDFA] flex flex-col lg:flex-row">

        <!-- 1. Sidebar Navigasi Sesuai Role (Desktop Fixed 250px / Mobile Drawer) -->
        @if(auth()->check() && auth()->user()->role === 'admin')
            @include('components.sidebar-admin')
        @else
            @include('components.sidebar-perawat')
        @endif

        <!-- 2. Main Content Wrapper: Padding Kiri lg:pl-[250px] & min-w-0 -->
        <div id="mainContentWrapper" class="flex-1 w-full flex flex-col min-w-0 lg:pl-[250px] min-h-screen justify-between transition-all duration-300 ease-in-out">

            <!-- Topbar Sticky Header -->
            @include('components.topbar')

            <!-- Container Konten Utama Terpusat (Maks 1440px) -->
            <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8 max-w-[1440px] w-full mx-auto space-y-6">

                <!-- Inline Notification Banner -->
                @if(session('success'))
                    <div class="bg-white border border-[#E8ECEB] border-l-4 border-l-[#15803D] text-[#0F1E1D] text-sm px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-[#DCFCE7] text-[#166534] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-semibold text-[#166534]">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#2D3B39] hover:text-[#0F1E1D] font-bold text-lg p-1">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-white border border-[#E8ECEB] border-l-4 border-l-[#DC2626] text-[#991B1B] text-sm px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-[#FEE2E2] text-[#B91C1C] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-[#B91C1C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <span class="font-semibold text-[#991B1B]">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#B91C1C] hover:text-[#7F1D1D] font-bold text-lg p-1">&times;</button>
                    </div>
                @endif

                <!-- Slot Konten Halaman Spesifik -->
                <div>
                    @yield('content')
                </div>
            </main>

            <!-- Footer Bar Status Sistem -->
            <footer class="border-t border-[#E8ECEB] bg-white px-4 sm:px-6 lg:px-8 py-4 text-xs text-[#2D3B39] font-medium flex flex-col sm:flex-row items-center justify-between gap-3 select-none">
                <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-start">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#00B9AD] animate-pulse"></span>
                    <span>Status Sistem: <strong class="text-[#0F1E1D]">Berjalan Normal & Terhubung</strong></span>
                    <span class="text-[#3C4947] hidden sm:inline">•</span>
                    <span class="text-[#006A63] font-semibold">JANTERA AI Engine Active</span>
                </div>
                <div>
                    <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.informasi-sistem') : '#' }}" class="text-[#006A63] hover:text-[#00B9AD] hover:underline font-semibold inline-flex items-center gap-1.5 transition">
                        <span>Informasi Model & Sistem</span>
                        <svg class="w-4 h-4 text-[#00B9AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </footer>
        </div>
    </div>

    <!-- Script Global: Responsive Sidebar Toggle (Desktop & Mobile), Auto Loading State & Toast Auto-Dismiss -->
    <script>
        function openMobileSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) sidebar.classList.remove('-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }

        function updateSidebarToggleState() {
            const btn = document.getElementById('sidebarToggleBtn');
            if (!btn) return;
            const isDesktop = window.innerWidth >= 1024;
            if (isDesktop) {
                const isCollapsed = document.documentElement.getAttribute('data-sidebar-collapsed') === 'true';
                btn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
            } else {
                const sidebar = document.getElementById('mainSidebar');
                const isOpen = sidebar ? !sidebar.classList.contains('-translate-x-full') : false;
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        }

        function toggleSidebar() {
            if (window.innerWidth >= 1024) {
                const html = document.documentElement;
                const isCollapsed = html.getAttribute('data-sidebar-collapsed') === 'true';
                if (isCollapsed) {
                    html.removeAttribute('data-sidebar-collapsed');
                    try { localStorage.setItem('jantera_sidebar_collapsed', 'false'); } catch (e) {}
                } else {
                    html.setAttribute('data-sidebar-collapsed', 'true');
                    try { localStorage.setItem('jantera_sidebar_collapsed', 'true'); } catch (e) {}
                }
                updateSidebarToggleState();
                setTimeout(function () {
                    window.dispatchEvent(new Event('resize'));
                }, 320);
            } else {
                const sidebar = document.getElementById('mainSidebar');
                if (sidebar && sidebar.classList.contains('-translate-x-full')) {
                    openMobileSidebar();
                } else {
                    closeMobileSidebar();
                }
                updateSidebarToggleState();
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && window.innerWidth < 1024) {
                closeMobileSidebar();
                updateSidebarToggleState();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const backdrop = document.getElementById('sidebarBackdrop');
                if (backdrop) backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
            }
            updateSidebarToggleState();
        });

        document.addEventListener('DOMContentLoaded', function() {
            updateSidebarToggleState();

            // Auto dismiss floating toasts after 6 seconds
            const toasts = document.querySelectorAll('#toastContainer > div');
            toasts.forEach(toast => {
                setTimeout(() => {
                    toast.style.transition = 'all 0.5s ease';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100%)';
                    setTimeout(() => toast.remove(), 500);
                }, 6000);
            });

            // Global Form Submit Loading State & Double Submit Prevention
            document.querySelectorAll('form:not(.no-auto-loading)').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (e.defaultPrevented) return;

                    if (this.checkValidity && !this.checkValidity()) {
                        return; // Let browser HTML5 validation handle invalid forms
                    }

                    const submitBtn = this.querySelector('button[type="submit"]:not([disabled])');
                    if (submitBtn) {
                        const originalHtml = submitBtn.innerHTML;
                        const originalText = submitBtn.innerText.trim();
                        submitBtn.dataset.originalHtml = originalHtml;
                        
                        let loadingText = 'Memproses...';
                        if (originalText.includes('Simpan') || originalText.includes('Tambah') || originalText.includes('Daftar')) {
                            loadingText = 'Menyimpan Data...';
                        } else if (originalText.includes('Proses') || originalText.includes('Cari') || originalText.includes('Hitung')) {
                            loadingText = 'Memproses AI...';
                        } else if (originalText.includes('Masuk') || originalText.includes('Login')) {
                            loadingText = 'Memverifikasi...';
                        }

                        // Preservasi name & value tombol submit jika ada
                        if (submitBtn.name && submitBtn.value) {
                            let hiddenInput = this.querySelector(`input[name="${submitBtn.name}"]`);
                            if (!hiddenInput) {
                                hiddenInput = document.createElement('input');
                                hiddenInput.type = 'hidden';
                                hiddenInput.name = submitBtn.name;
                                this.appendChild(hiddenInput);
                            }
                            hiddenInput.value = submitBtn.value;
                        }

                        setTimeout(() => {
                            submitBtn.disabled = true;
                            submitBtn.dataset.loadingActive = 'true';
                            submitBtn.classList.add('opacity-80', 'cursor-wait');
                            submitBtn.innerHTML = `
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>${loadingText}</span>
                            `;
                        }, 50);

                        // Safety Timeout 8 Detik: Kembalikan tombol jika halaman tidak berpindah
                        setTimeout(() => {
                            if (submitBtn && submitBtn.disabled) {
                                submitBtn.disabled = false;
                                delete submitBtn.dataset.loadingActive;
                                submitBtn.classList.remove('opacity-80', 'cursor-wait');
                                submitBtn.innerHTML = originalHtml;
                            }
                        }, 8000);
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
