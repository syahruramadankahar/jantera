<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - JANTERA</title>

    <!-- Google Fonts: Poppins & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                            'bg-light': '#ECFDFA',
                            'bg-surface': '#F8FAFA',
                            'text-main': '#0F1E1D',
                            'text-header': '#0F1E1D',
                            'text-muted': '#2D3B39',
                            'text-secondary': '#3C4947',
                            border: '#E8ECEB',
                            'border-teal': '#CBD5D3',
                            danger: '#DC2626',
                            'warning-bg': '#FFF7ED',
                            'warning-border': '#EA580C',
                            'warning-text': '#9A3412',
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', '"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                        mono: ['"Liberation Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #0F1E1D;
            background-color: #ECFDFA;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-size: 14px;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            color: #0F1E1D;
        }
        .font-mono, code {
            font-family: 'Liberation Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        svg {
            shape-rendering: geometricPrecision;
            flex-shrink: 0;
        }
        button, a, input {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-hover-lift:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 106, 99, 0.14);
        }
    </style>
</head>
<body class="bg-[#ECFDFA] min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 lg:p-8 antialiased selection:bg-[#00B9AD] selection:text-white">
    @include('components.page-loader')

    @yield('content')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    if (this.checkValidity && !this.checkValidity()) return;
                    const submitBtn = this.querySelector('button[type="submit"]:not([disabled])');
                    if (submitBtn) {
                        const originalHtml = submitBtn.innerHTML;
                        submitBtn.dataset.originalHtml = originalHtml;
                        setTimeout(() => {
                            submitBtn.disabled = true;
                            submitBtn.dataset.loadingActive = 'true';
                            submitBtn.classList.add('opacity-80', 'cursor-wait');
                            submitBtn.innerHTML = `
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Memverifikasi...</span>
                            `;
                        }, 10);
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
