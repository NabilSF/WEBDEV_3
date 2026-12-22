{{--
    Login Portal Mahasiswa Inventra (route: mahasiswa.login, POST ke mahasiswa.authenticate)
    Desain: Google Stitch, disesuaikan ke form & route asli.
    Berdiri sendiri dengan Tailwind CDN; tidak memakai Bootstrap / mahasiswa.css.
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Mahasiswa — Inventra Lab PTIK UNS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'blush-tint': '#FDE8EE',
                        'blush-border': '#F3B8C8',
                        'sage-tint': '#EAF5E6',
                        'clover-green': '#7AB85C',
                        'blossom-gold': '#F2C94C',
                        'light-primary': '#2D6824',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#46823B',
                        'light-on-primary-container': '#F8FFF0',
                        'light-secondary': '#91475D',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#FDA1B9',
                        'light-on-secondary-container': '#79344A',
                        'light-tertiary': '#765700',
                        'light-on-tertiary': '#FFFFFF',
                        'light-tertiary-container': '#956E00',
                        'light-on-tertiary-container': '#FFFBFF',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#FEF9F1',
                        'light-on-background': '#1D1B17',
                        'light-surface': '#FEF9F1',
                        'light-surface-dim': '#DED9D2',
                        'light-surface-bright': '#FEF9F1',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F8F3EB',
                        'light-surface-container': '#F2EDE6',
                        'light-surface-container-high': '#ECE7E0',
                        'light-surface-container-highest': '#E7E2DA',
                        'light-on-surface': '#1D1B17',
                        'light-surface-variant': '#DDE5D5',
                        'light-on-surface-variant': '#41493D',
                        'light-outline': '#717A6C',
                        'light-outline-variant': '#C1C9BA',
                        'light-inverse-surface': '#32302B',
                        'light-inverse-on-surface': '#F5F0E8',
                        'light-inverse-primary': '#96D785',
                        'light-shadow': '#000000',
                        'light-scrim': '#000000',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '64px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'body': ['"Instrument Sans"', 'sans-serif'],
                        'label': ['"Instrument Sans"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['52px', {
                            lineHeight: '60px',
                            letterSpacing: '-1.0px',
                            fontWeight: '800'
                        }],
                        'display-lg-mobile': ['32px', {
                            lineHeight: '38px',
                            letterSpacing: '-0.5px',
                            fontWeight: '800'
                        }],
                        'headline-lg': ['36px', {
                            lineHeight: '44px',
                            letterSpacing: '-0.5px',
                            fontWeight: '700'
                        }],
                        'headline-lg-mobile': ['28px', {
                            lineHeight: '34px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-md': ['28px', {
                            lineHeight: '36px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-sm': ['22px', {
                            lineHeight: '28px',
                            letterSpacing: '0px',
                            fontWeight: '700'
                        }],
                        'title-lg': ['18px', {
                            lineHeight: '26px',
                            letterSpacing: '0px',
                            fontWeight: '700'
                        }],
                        'title-md': ['16px', {
                            lineHeight: '24px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '26px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'body-md': ['14px', {
                            lineHeight: '22px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'label-lg': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0.1px',
                            fontWeight: '600'
                        }],
                        'label-md': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.3px',
                            fontWeight: '600'
                        }],
                        'label-sm': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.4px',
                            fontWeight: '600'
                        }],
                        'mono-md': ['13px', {
                            lineHeight: '18px',
                            letterSpacing: '0px',
                            fontWeight: '500'
                        }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '240ms',
                        'surface-exit': '150ms',
                    },
                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'surface-exit': '0ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
        if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }

        [hidden] {
            display: none !important;
        }

        .botanical-login-bg {
            background-image:
                radial-gradient(circle at 6% 10%, rgba(210, 232, 185, 0.62) 0%, rgba(210, 232, 185, 0) 34%),
                radial-gradient(circle at 95% 12%, rgba(253, 198, 214, 0.58) 0%, rgba(253, 198, 214, 0) 34%),
                radial-gradient(circle at 5% 88%, rgba(210, 232, 185, 0.48) 0%, rgba(210, 232, 185, 0) 32%),
                radial-gradient(circle at 50% 85%, rgba(253, 198, 214, 0.36) 0%, rgba(253, 198, 214, 0) 36%);
        }
    </style>
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-blush-tint selection:text-light-on-secondary-container">
    <main class="min-h-screen relative overflow-hidden botanical-login-bg flex items-center justify-center p-6">

        <!-- Decorative Botanical Motifs (non-interactive) -->
        <div class="pointer-events-none select-none" aria-hidden="true">
            <!-- Top-left clover -->
            <svg class="w-16 h-16 text-clover-green opacity-85 absolute top-14 left-24 hidden sm:block" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="9.2" cy="8.8" r="3.4"></circle>
                <circle cx="14.8" cy="8.8" r="3.4"></circle>
                <circle cx="9.2" cy="14.4" r="3.4"></circle>
                <circle cx="14.8" cy="14.4" r="3.4"></circle>
                <path d="M12 14.5v5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
            </svg>

            <!-- Top-left-center leaf sprig -->
            <svg class="w-16 h-16 text-clover-green opacity-75 absolute top-28 left-80 -rotate-12 hidden lg:block" viewBox="0 0 48 48" fill="none">
                <path d="M10 38C18 30 26 22 36 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"></path>
                <path d="M22 26C16 24 14 19 18 15C22 18 24 22 22 26Z" fill="currentColor"></path>
                <path d="M28 20C34 22 36 27 32 31C28 28 26 24 28 20Z" fill="currentColor"></path>
                <path d="M33 14C31 9 35 6 39 9C40 13 37 15 33 14Z" fill="currentColor"></path>
            </svg>

            <!-- Mid-left pink sakura blossom -->
            <svg class="w-20 h-20 absolute top-1/2 -translate-y-12 left-32 hidden md:block" viewBox="0 0 64 64" fill="none">
                <g fill="#FDE8EE" stroke="#F3B8C8" stroke-width="1.4">
                    <path d="M32 10C35 16 38 22 32 28C26 22 29 16 32 10Z"></path>
                    <path d="M53 25C47 28 41 31 35 25C41 19 47 22 53 25Z"></path>
                    <path d="M45 50C40 45 36 39 40 33C46 37 47 44 45 50Z"></path>
                    <path d="M19 50C17 44 18 37 24 33C28 39 24 45 19 50Z"></path>
                    <path d="M11 25C17 22 23 19 29 25C23 31 17 28 11 25Z"></path>
                </g>
                <circle cx="32" cy="30" r="4.5" fill="#F2C94C"></circle>
            </svg>

            <!-- Mid-left small clover -->
            <svg class="w-10 h-10 text-clover-green opacity-80 absolute bottom-1/3 left-72 hidden lg:block" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="9.2" cy="8.8" r="3.4"></circle>
                <circle cx="14.8" cy="8.8" r="3.4"></circle>
                <circle cx="9.2" cy="14.4" r="3.4"></circle>
                <circle cx="14.8" cy="14.4" r="3.4"></circle>
                <path d="M12 14.5v5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
            </svg>

            <!-- Mid-right clover -->
            <svg class="w-12 h-12 text-clover-green opacity-85 absolute top-1/2 right-44 hidden md:block" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="9.2" cy="8.8" r="3.4"></circle>
                <circle cx="14.8" cy="8.8" r="3.4"></circle>
                <circle cx="9.2" cy="14.4" r="3.4"></circle>
                <circle cx="14.8" cy="14.4" r="3.4"></circle>
                <path d="M12 14.5v5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
            </svg>

            <!-- Top-right-center pink tulip with sage leaves -->
            <svg class="w-20 h-20 absolute top-24 right-80 hidden lg:block" viewBox="0 0 64 64" fill="none">
                <path d="M32 54V30" stroke="#7AB85C" stroke-width="2.5" stroke-linecap="round"></path>
                <path d="M32 48C24 46 20 40 22 34C27 36 31 41 32 48Z" fill="#7AB85C" opacity="0.85"></path>
                <path d="M32 46C40 44 44 38 42 32C37 34 33 39 32 46Z" fill="#7AB85C" opacity="0.85"></path>
                <path d="M22 22C22 14 27 11 32 16C37 11 42 14 42 22C42 28 37 32 32 32C27 32 22 28 22 22Z" fill="#FDA1B9" stroke="#F3B8C8" stroke-width="1.2"></path>
            </svg>

            <!-- Top-right white 5-petal blossom -->
            <svg class="w-28 h-28 absolute top-14 right-16 hidden sm:block" viewBox="0 0 64 64" fill="none">
                <g fill="#FFFFFF" stroke="#F3B8C8" stroke-width="1.2">
                    <circle cx="32" cy="15" r="9.5"></circle>
                    <circle cx="48" cy="26.5" r="9.5"></circle>
                    <circle cx="42" cy="45" r="9.5"></circle>
                    <circle cx="22" cy="45" r="9.5"></circle>
                    <circle cx="16" cy="26.5" r="9.5"></circle>
                </g>
                <circle cx="32" cy="31.5" r="6.5" fill="#F2C94C" stroke="#E0B136" stroke-width="1"></circle>
            </svg>

            <!-- Mid-right leaf sprig -->
            <svg class="w-16 h-16 text-clover-green opacity-75 absolute top-72 right-24 rotate-12 hidden lg:block" viewBox="0 0 48 48" fill="none">
                <path d="M10 38C18 30 26 22 36 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"></path>
                <path d="M22 26C16 24 14 19 18 15C22 18 24 22 22 26Z" fill="currentColor"></path>
                <path d="M28 20C34 22 36 27 32 31C28 28 26 24 28 20Z" fill="currentColor"></path>
                <path d="M33 14C31 9 35 6 39 9C40 13 37 15 33 14Z" fill="currentColor"></path>
            </svg>

            <!-- Bottom-left white 5-petal blossom -->
            <svg class="w-24 h-24 absolute bottom-20 left-10 hidden sm:block" viewBox="0 0 64 64" fill="none">
                <g fill="#FFFFFF" stroke="#F3B8C8" stroke-width="1.2">
                    <circle cx="32" cy="15" r="9.5"></circle>
                    <circle cx="48" cy="26.5" r="9.5"></circle>
                    <circle cx="42" cy="45" r="9.5"></circle>
                    <circle cx="22" cy="45" r="9.5"></circle>
                    <circle cx="16" cy="26.5" r="9.5"></circle>
                </g>
                <circle cx="32" cy="31.5" r="6" fill="#F2C94C" stroke="#E0B136" stroke-width="1"></circle>
            </svg>

            <!-- Bottom-left-center pink sakura blossom -->
            <svg class="w-16 h-16 absolute bottom-16 left-96 hidden lg:block" viewBox="0 0 64 64" fill="none">
                <g fill="#FDE8EE" stroke="#F3B8C8" stroke-width="1.4">
                    <path d="M32 10C35 16 38 22 32 28C26 22 29 16 32 10Z"></path>
                    <path d="M53 25C47 28 41 31 35 25C41 19 47 22 53 25Z"></path>
                    <path d="M45 50C40 45 36 39 40 33C46 37 47 44 45 50Z"></path>
                    <path d="M19 50C17 44 18 37 24 33C28 39 24 45 19 50Z"></path>
                    <path d="M11 25C17 22 23 19 29 25C23 31 17 28 11 25Z"></path>
                </g>
                <circle cx="32" cy="30" r="4.5" fill="#F2C94C"></circle>
            </svg>

            <!-- Bottom-right white 5-petal blossom -->
            <svg class="w-20 h-20 absolute bottom-12 right-28 hidden sm:block" viewBox="0 0 64 64" fill="none">
                <g fill="#FFFFFF" stroke="#F3B8C8" stroke-width="1.3">
                    <circle cx="32" cy="15" r="9.5"></circle>
                    <circle cx="48" cy="26.5" r="9.5"></circle>
                    <circle cx="42" cy="45" r="9.5"></circle>
                    <circle cx="22" cy="45" r="9.5"></circle>
                    <circle cx="16" cy="26.5" r="9.5"></circle>
                </g>
                <circle cx="32" cy="31.5" r="6" fill="#F2C94C"></circle>
            </svg>

            <!-- Bottom-right-center leaf sprig -->
            <svg class="w-16 h-16 text-clover-green opacity-75 absolute bottom-24 right-80 -rotate-45 hidden lg:block" viewBox="0 0 48 48" fill="none">
                <path d="M10 38C18 30 26 22 36 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"></path>
                <path d="M22 26C16 24 14 19 18 15C22 18 24 22 22 26Z" fill="currentColor"></path>
                <path d="M28 20C34 22 36 27 32 31C28 28 26 24 28 20Z" fill="currentColor"></path>
                <path d="M33 14C31 9 35 6 39 9C40 13 37 15 33 14Z" fill="currentColor"></path>
            </svg>

            <!-- Gold stars & sparkles -->
            <svg class="w-6 h-6 text-blossom-gold opacity-85 absolute top-44 left-64 hidden md:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-5 h-5 text-blossom-gold opacity-85 absolute top-20 left-1/3 hidden lg:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-5 h-5 text-blossom-gold opacity-85 absolute top-36 right-72 hidden md:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-6 h-6 text-blossom-gold opacity-85 absolute top-1/3 right-24 hidden lg:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-5 h-5 text-blossom-gold opacity-80 absolute bottom-44 left-56 hidden md:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-6 h-6 text-blossom-gold opacity-85 absolute bottom-20 left-1/3 hidden lg:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-6 h-6 text-blossom-gold opacity-85 absolute bottom-32 right-48 hidden md:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
            <svg class="w-5 h-5 text-blossom-gold opacity-80 absolute bottom-1/3 right-96 hidden lg:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2L12 2z"></path>
            </svg>
        </div>

        <!-- Centered Login Card -->
        <section aria-labelledby="portal-heading" class="relative z-10 w-full max-w-md bg-light-surface-container-lowest rounded-xl border border-blush-border/40 shadow-[0_24px_60px_-14px_rgba(243,184,200,0.45)] p-8 md:p-10 flex flex-col gap-6">
            <!-- Header & Brand Mark -->
            <header class="flex flex-col items-center text-center gap-3">
                <div class="w-14 h-14 rounded-lg bg-gradient-to-br from-blush-tint to-light-secondary-container/45 border border-blush-border/50 shadow-[0_10px_24px_-8px_rgba(243,184,200,0.65)] flex items-center justify-center mb-1" aria-hidden="true">
                    <svg class="w-7 h-7 text-light-primary" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                        <path d="M12 14.5v5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
                    </svg>
                </div>

                <div class="flex flex-col gap-1">
                    <h1 id="portal-heading" class="font-headline text-headline-sm text-light-on-surface tracking-tight text-balance">
                        Portal Mahasiswa
                    </h1>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Inventra — Laboratorium Komputer PTIK UNS
                    </p>
                </div>
            </header>

            <!-- Login Form -->
            {{-- Pesan flash: kunci sama dengan partials/flash.blade.php (success, info, warning, error) --}}
            @php
            $flashStyles = [
            'success' => ['bg-sage-tint text-light-primary border-light-outline-variant', 'check_circle'],
            'info' => ['bg-light-surface-container text-light-on-surface-variant border-light-outline-variant', 'info'],
            'warning' => ['bg-[#FFF6DC] text-light-tertiary border-blossom-gold/60', 'warning'],
            'error' => ['bg-light-error-container text-light-on-error-container border-light-error/30', 'cancel'],
            ];
            // Error validasi selain nama/nim (mis. "NIM atau nama tidak cocok" dengan key lain)
            $otherErrors = collect($errors->getMessages())->except(['nama', 'nim'])->flatten();
            @endphp

            @foreach ($flashStyles as $key => [$classes, $icon])
            @if (session($key))
            <div role="alert" class="flex items-start gap-2 rounded-md border px-4 py-3 font-body text-body-md {{ $classes }}">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">{{ $icon }}</span>
                <span class="flex-1">{{ session($key) }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" class="shrink-0 opacity-70 hover:opacity-100">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
            @endif
            @endforeach

            @if ($otherErrors->isNotEmpty())
            <div role="alert" class="flex items-start gap-2 rounded-md border px-4 py-3 font-body text-body-md bg-light-error-container text-light-on-error-container border-light-error/30">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
                <ul class="flex-1 list-disc ps-4">
                    @foreach ($otherErrors as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" class="shrink-0 opacity-70 hover:opacity-100">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
            @endif

            <form method="POST" action="{{ route('mahasiswa.authenticate') }}" novalidate class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-2">
                    <label for="nama" class="font-label text-label-lg text-light-on-surface">
                        Nama Lengkap
                    </label>
                    <input id="nama" name="nama" type="text" autocomplete="name" placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}" autofocus
                        @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
                        class="w-full rounded-md border bg-light-surface-container-lowest px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-2 focus:outline-none transition-colors duration-state-change {{ $errors->has('nama') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-sage-tint' }}">
                    @error('nama')
                    <p id="nama-error" class="font-body text-body-md text-light-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="nim" class="font-label text-label-lg text-light-on-surface">
                        NIM
                    </label>
                    <input id="nim" name="nim" type="text" autocomplete="username" placeholder="Contoh: K3522001"
                        value="{{ old('nim') }}"
                        @error('nim') aria-invalid="true" aria-describedby="nim-error" @enderror
                        class="w-full rounded-md border bg-light-surface-container-lowest px-4 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-2 focus:outline-none transition-colors duration-state-change {{ $errors->has('nim') ? 'border-light-error focus:border-light-error focus:ring-light-error-container' : 'border-light-outline-variant focus:border-light-primary focus:ring-sage-tint' }}">
                    @error('nim')
                    <p id="nim-error" class="font-body text-body-md text-light-error">{{ $message }}</p>
                    @enderror
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Gunakan nama dan NIM yang telah didaftarkan admin laboratorium.
                    </p>
                </div>

                <!-- button-with-icon -->
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>

            <!-- Footer Link -->
            <footer class="pt-2 text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Petugas laboratorium?
                    <a href="{{ route('admin.login') }}" class="font-label text-label-lg text-light-primary hover:text-light-primary-container transition-colors duration-state-change">
                        Masuk sebagai admin
                    </a>
                </p>
            </footer>
        </section>
    </main>


</body>

</html>