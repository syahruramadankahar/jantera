@php
    $total = $paginator->total();
    $firstItem = $paginator->firstItem() ?? 0;
    $lastItem = $paginator->lastItem() ?? 0;
    $currentPage = $paginator->currentPage();
    $lastPage = max(1, $paginator->lastPage());
    $uid = 'pg_' . \Illuminate\Support\Str::random(6);

    // Ambil seluruh query string selain 'page' untuk dipertahankan saat jump-to-page
    $preservedParams = request()->except('page');
    $flattenInputs = function (array $items, string $prefix = '') use (&$flattenInputs): array {
        $result = [];
        foreach ($items as $key => $value) {
            $name = $prefix === '' ? (string) $key : "{$prefix}[{$key}]";
            if (is_array($value)) {
                $result = array_merge($result, $flattenInputs($value, $name));
            } elseif ($value !== null) {
                $result[] = ['name' => $name, 'value' => (string) $value];
            }
        }
        return $result;
    };
    $hiddenInputs = $flattenInputs($preservedParams);
@endphp

@if ($total > 0)
    <nav role="navigation"
         aria-label="Navigasi Halaman"
         class="w-full flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-[#2D3B39] select-none">

        {{-- Sisi Kiri: Ringkasan Data --}}
        <div class="text-center md:text-left font-medium text-[#2D3B39]">
            Menampilkan <strong class="font-bold text-[#0F1E1D]">{{ $firstItem }}</strong>&ndash;<strong class="font-bold text-[#0F1E1D]">{{ $lastItem }}</strong> dari <strong class="font-bold text-[#006A63]">{{ $total }}</strong> data
        </div>

        {{-- Sisi Kanan: Kontrol Navigasi Interaktif (Panah, Input Halaman, & Slider) --}}
        <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center md:justify-end gap-2.5 sm:gap-3 w-full md:w-auto">

            {{-- 1. Tombol Panah Navigasi (« ‹ ... › ») + 2. Kolom Input Jump to Page --}}
            <div class="flex flex-wrap items-center justify-center gap-1.5">
                {{-- Halaman Pertama («) --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true"
                          aria-label="Halaman Pertama"
                          title="Halaman Pertama"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-[#F1F5F4] text-[#3C4947] cursor-not-allowed font-bold">
                        &laquo;
                    </span>
                @else
                    <a href="{{ $paginator->url(1) }}"
                       rel="first"
                       aria-label="Halaman Pertama"
                       title="Halaman Pertama"
                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-white text-[#2D3B39] hover:bg-[#E6F7F4] hover:border-[#00B9AD] hover:text-[#006A63] transition font-bold shadow-sm">
                        &laquo;
                    </a>
                @endif

                {{-- Halaman Sebelumnya (‹) --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true"
                          aria-label="Halaman Sebelumnya"
                          title="Sebelumnya"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-[#F1F5F4] text-[#3C4947] cursor-not-allowed font-bold">
                        &lsaquo;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                       rel="prev"
                       aria-label="Halaman Sebelumnya"
                       title="Sebelumnya"
                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-white text-[#2D3B39] hover:bg-[#E6F7F4] hover:border-[#00B9AD] hover:text-[#006A63] transition font-bold shadow-sm">
                        &lsaquo;
                    </a>
                @endif

                {{-- Form Lompat ke Halaman Tertentu (Jump to Page) --}}
                <form id="{{ $uid }}_form"
                      method="GET"
                      action="{{ url()->current() }}"
                      class="no-auto-loading inline-flex items-center gap-1.5 px-1.5 py-0.5 rounded-lg bg-[#F8FAFA] border border-[#E8ECEB]">
                    @foreach ($hiddenInputs as $hidden)
                        <input type="hidden" name="{{ $hidden['name'] }}" value="{{ $hidden['value'] }}">
                    @endforeach

                    <label for="{{ $uid }}_input" class="text-[11px] font-semibold text-[#2D3B39] pl-1">Hal.</label>
                    <input type="number"
                           id="{{ $uid }}_input"
                           name="page"
                           min="1"
                           max="{{ $lastPage }}"
                           value="{{ $currentPage }}"
                           aria-label="Nomor Halaman"
                           class="w-14 h-7 text-center rounded-md border border-[#E8ECEB] bg-white text-xs font-bold text-[#0F1E1D] focus:border-[#00B9AD] focus:ring-2 focus:ring-[#00B9AD]/25 outline-none">
                    <span class="text-[11px] font-semibold text-[#2D3B39]">/ {{ $lastPage }}</span>

                    <button type="submit"
                            class="h-7 px-2.5 rounded-md bg-[#00B9AD] hover:bg-[#008F85] text-white text-[11px] font-bold transition shadow-sm">
                        Buka
                    </button>
                </form>

                {{-- Halaman Berikutnya (›) --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                       rel="next"
                       aria-label="Halaman Berikutnya"
                       title="Berikutnya"
                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-white text-[#2D3B39] hover:bg-[#E6F7F4] hover:border-[#00B9AD] hover:text-[#006A63] transition font-bold shadow-sm">
                        &rsaquo;
                    </a>
                @else
                    <span aria-disabled="true"
                          aria-label="Halaman Berikutnya"
                          title="Berikutnya"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-[#F1F5F4] text-[#3C4947] cursor-not-allowed font-bold">
                        &rsaquo;
                    </span>
                @endif

                {{-- Halaman Terakhir (») --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->url($lastPage) }}"
                       rel="last"
                       aria-label="Halaman Terakhir"
                       title="Halaman Terakhir"
                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-white text-[#2D3B39] hover:bg-[#E6F7F4] hover:border-[#00B9AD] hover:text-[#006A63] transition font-bold shadow-sm">
                        &raquo;
                    </a>
                @else
                    <span aria-disabled="true"
                          aria-label="Halaman Terakhir"
                          title="Halaman Terakhir"
                          class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-[#E8ECEB] bg-[#F1F5F4] text-[#3C4947] cursor-not-allowed font-bold">
                        &raquo;
                    </span>
                @endif
            </div>

            {{-- 3. Kontrol Slide Kiri (Turun) & Kanan (Naik) --}}
            @if ($lastPage > 1)
                <div class="flex items-center gap-2 px-2.5 py-1 rounded-lg bg-[#F8FAFA] border border-[#E8ECEB]">
                    <span class="text-[10px] font-bold text-[#2D3B39] font-mono">1</span>
                    <input type="range"
                           id="{{ $uid }}_slider"
                           min="1"
                           max="{{ $lastPage }}"
                           step="1"
                           value="{{ $currentPage }}"
                           aria-label="Geser untuk memilih halaman"
                           title="Geser kiri/kanan untuk berpindah halaman"
                           class="w-32 sm:w-28 md:w-32 h-1.5 bg-[#E0F1EF] rounded-lg appearance-none cursor-pointer accent-[#00B9AD]">
                    <span class="text-[10px] font-bold text-[#2D3B39] font-mono">{{ $lastPage }}</span>
                </div>
            @endif
        </div>
    </nav>

    <script>
        (function () {
            const form = document.getElementById('{{ $uid }}_form');
            const pageInput = document.getElementById('{{ $uid }}_input');
            const slider = document.getElementById('{{ $uid }}_slider');
            const maxPage = {{ $lastPage }};
            const currentPage = {{ $currentPage }};

            function clampPage(val) {
                const parsed = parseInt(val, 10);
                if (isNaN(parsed) || parsed < 1) return 1;
                if (parsed > maxPage) return maxPage;
                return parsed;
            }

            function submitJumpForm() {
                if (!form || !pageInput) return;
                pageInput.value = clampPage(pageInput.value);
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    if (typeof window.showJanteraPageLoader === 'function') {
                        window.showJanteraPageLoader('Memproses...');
                    }
                    form.submit();
                }
            }

            if (form && pageInput) {
                form.addEventListener('submit', function () {
                    pageInput.value = clampPage(pageInput.value);
                });

                pageInput.addEventListener('input', function () {
                    if (slider && this.value !== '') {
                        slider.value = clampPage(this.value);
                    }
                });
            }

            if (slider && pageInput) {
                slider.addEventListener('input', function () {
                    pageInput.value = this.value;
                });

                slider.addEventListener('change', function () {
                    const targetPage = clampPage(this.value);
                    pageInput.value = targetPage;
                    if (targetPage !== currentPage) {
                        submitJumpForm();
                    }
                });
            }
        })();
    </script>
@else
    <div class="w-full text-center md:text-left text-xs font-medium text-[#2D3B39]">
        Menampilkan <strong class="font-bold text-[#0F1E1D]">0</strong> data
    </div>
@endif
