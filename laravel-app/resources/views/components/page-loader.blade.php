<!-- Component: Global Page & Form Loading Overlay JANTERA (Transparan & Modern) -->
<div id="janteraPageLoader"
     role="status"
     aria-live="polite"
     aria-hidden="true"
     class="fixed inset-0 z-[100] bg-slate-900/25 flex items-center justify-center p-4 hidden opacity-0 select-none transition-opacity duration-200 ease-out">
    <div class="flex flex-col items-center justify-center text-center gap-4">
        <!-- Logo JANTERA di Lingkaran Putih dengan Dua Cincin Animasi -->
        <div class="relative w-24 h-24 flex items-center justify-center">
            <!-- Cincin 1: Efek Denyut / Ripple Halus -->
            <div class="absolute inset-2 rounded-full bg-[#6AF9E2]/30 border border-[#00B9AD]/40 animate-ping" style="animation-duration: 1.8s;"></div>

            <!-- Cincin 2: Spinner Luar Berputar Mulus -->
            <div class="absolute inset-0 rounded-full border-4 border-[#00B9AD] border-t-transparent border-b-[#48DCC6] animate-spin shadow-sm"></div>

            <!-- Lingkaran Putih Tengah + Ikon Hati JANTERA -->
            <div class="relative w-16 h-16 rounded-full bg-white shadow-lg border border-[#E6F7F4] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-8 h-8 text-[#00B9AD] animate-pulse"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.4"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    <path d="M12 5v14"/>
                </svg>
            </div>
        </div>

        <!-- Kapsul Teks Status + Animasi Titik Bergerak Halus -->
        <div class="inline-flex items-center gap-2 bg-white text-[#006A63] shadow-md border border-[#E8ECEB] rounded-full px-4 py-1.5 text-xs font-semibold tracking-wide">
            <span id="janteraPageLoaderText">Memuat halaman...</span>
            <span class="inline-flex items-center gap-1" aria-hidden="true">
                <span class="w-1.5 h-1.5 rounded-full bg-[#00B9AD] animate-bounce" style="animation-delay: 0ms; animation-duration: 900ms;"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#2AC9B4] animate-bounce" style="animation-delay: 150ms; animation-duration: 900ms;"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#006A63] animate-bounce" style="animation-delay: 300ms; animation-duration: 900ms;"></span>
            </span>
        </div>
    </div>
</div>

<script>
    (function () {
        let loaderTimeoutId = null;
        let hideTransitionId = null;

        window.showJanteraPageLoader = function (text) {
            const loader = document.getElementById('janteraPageLoader');
            const label = document.getElementById('janteraPageLoaderText');
            if (!loader) return;

            clearTimeout(hideTransitionId);

            if (label) {
                label.textContent = text || 'Memuat halaman...';
            }

            loader.classList.remove('hidden');
            loader.setAttribute('aria-hidden', 'false');

            requestAnimationFrame(function () {
                loader.classList.remove('opacity-0');
                loader.classList.add('opacity-100');
            });

            clearTimeout(loaderTimeoutId);
            loaderTimeoutId = setTimeout(function () {
                window.hideJanteraPageLoader();
            }, 10000);
        };

        window.hideJanteraPageLoader = function (immediate) {
            clearTimeout(loaderTimeoutId);
            clearTimeout(hideTransitionId);

            const loader = document.getElementById('janteraPageLoader');
            if (!loader) return;

            loader.classList.remove('opacity-100');
            loader.classList.add('opacity-0');
            loader.setAttribute('aria-hidden', 'true');

            if (immediate) {
                loader.classList.add('hidden');
                return;
            }

            hideTransitionId = setTimeout(function () {
                if (loader.classList.contains('opacity-0')) {
                    loader.classList.add('hidden');
                }
            }, 200);
        };

        function resetDisabledSubmitButtons() {
            document.querySelectorAll('button[type="submit"][data-loading-active="true"]').forEach(function (btn) {
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
                btn.disabled = false;
                btn.classList.remove('opacity-80', 'cursor-wait');
                delete btn.dataset.loadingActive;
            });
        }

        // Anti-macet: sembunyikan otomatis saat halaman siap atau kembali lewat tombol Back (bfcache)
        document.addEventListener('DOMContentLoaded', function () {
            window.hideJanteraPageLoader(true);
        });

        window.addEventListener('pageshow', function () {
            window.hideJanteraPageLoader(true);
            resetDisabledSubmitButtons();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.hideJanteraPageLoader();
            }
        });

        // Pemicu klik tautan navigasi internal yang aman
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                return;
            }

            const link = e.target.closest('a[href]');
            if (!link) return;

            if (link.hasAttribute('data-no-loader') || link.hasAttribute('download')) return;
            if ((link.getAttribute('target') || '').toLowerCase() === '_blank') return;

            const rawHref = (link.getAttribute('href') || '').trim();
            if (
                !rawHref ||
                rawHref === '#' ||
                rawHref.startsWith('#') ||
                rawHref.toLowerCase().startsWith('javascript:') ||
                rawHref.toLowerCase().startsWith('mailto:') ||
                rawHref.toLowerCase().startsWith('tel:')
            ) {
                return;
            }

            const onclickAttr = (link.getAttribute('onclick') || '').toLowerCase();
            if (onclickAttr.includes('print')) return;

            try {
                const targetUrl = new URL(link.href, window.location.href);
                if (targetUrl.origin !== window.location.origin) return;
                if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
                    return;
                }
            } catch (err) {
                return;
            }

            if (typeof window.closeMobileSidebar === 'function' && window.innerWidth < 1024) {
                window.closeMobileSidebar();
            }

            window.showJanteraPageLoader('Memuat halaman...');
        });

        // Pemicu submit formulir yang lolos validasi HTML5
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || e.defaultPrevented) return;
            if (form.hasAttribute('data-no-loader')) return;
            if ((form.getAttribute('target') || '').toLowerCase() === '_blank') return;
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

            window.showJanteraPageLoader('Memproses...');
        });
    })();
</script>
