{{--
    Landing page Inventra  (Route::view('/', 'landing')->name('landing'))
    Desain: Google Stitch, disesuaikan ke route dan konten asli.
    Berdiri sendiri dengan Tailwind CDN; tidak memakai layouts.app (Bootstrap).
--}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inventra, layanan inventaris dan peminjaman Laboratorium Komputer PTIK UNS.">
    <title>Inventra | Layanan Laboratorium PTIK UNS</title>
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

        details summary::-webkit-details-marker {
            display: none;
        }

        details[open] .accordion-chevron {
            transform: rotate(180deg);
        }

        .botanical-ambient-bg {
            background-image:
                radial-gradient(circle at 6% 6%, rgba(210, 232, 185, 0.55) 0%, rgba(210, 232, 185, 0) 34%),
                radial-gradient(circle at 94% 8%, rgba(253, 198, 214, 0.52) 0%, rgba(253, 198, 214, 0) 34%),
                radial-gradient(circle at 8% 58%, rgba(253, 198, 214, 0.30) 0%, rgba(253, 198, 214, 0) 30%),
                radial-gradient(circle at 92% 72%, rgba(210, 232, 185, 0.35) 0%, rgba(210, 232, 185, 0) 32%);
        }
    </style>
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-blush-tint selection:text-light-on-secondary-container">
    <div class="min-h-screen relative overflow-x-clip botanical-ambient-bg flex flex-col">

        <!-- Top Navigation -->
        <header class="sticky top-0 z-30 bg-light-surface/95 border-b border-light-outline-variant/60">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded-md">
                    <span class="relative w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center shadow-[0_8px_18px_-6px_rgba(45,104,36,0.45)] ring-2 ring-blush-border/70">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <!-- Lab monitor frame -->
                            <rect x="3" y="4" width="18" height="12" rx="2.5"></rect>
                            <!-- Monitor stand -->
                            <path d="M8 20h8"></path>
                            <path d="M12 16v4"></path>
                            <!-- Inventory box / check inside screen -->
                            <path d="M9 10l2 2 4-4" stroke="#F8C8D6" stroke-width="2.2"></path>
                        </svg>
                        <!-- Tiny botanical leaf accent -->
                        <span class="w-2.5 h-2.5 rounded-full bg-blush-border border border-light-surface-container-lowest absolute -top-1 -right-1" aria-hidden="true"></span>
                    </span>
                    <span class="font-headline text-title-lg text-light-on-surface tracking-tight">Inventra</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-8">
                    <a href="#layanan" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        <span>Layanan</span>
                    </a>
                    <a href="#cara-akses" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        <span>Cara akses</span>
                    </a>
                    <a href="#faq" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
                        <span>FAQ</span>
                    </a>
                </nav>

                <div class="relative">
                    <!-- button-with-icon -->
                    <button id="login-menu-button" type="button" aria-expanded="false" aria-controls="login-dropdown" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span>
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">expand_more</span>
                    </button>

                    <div id="login-dropdown" hidden class="absolute right-0 mt-2 w-60 rounded-lg bg-light-surface-container-lowest border border-blush-border shadow-[0_18px_40px_-12px_rgba(243,184,200,0.45)] p-2 z-40">
                        <a href="{{ route('mahasiswa.login') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md hover:bg-sage-tint text-light-on-surface transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">school</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-light-on-surface">Portal Mahasiswa</span>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Masuk dengan Nama &amp; NIM</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.login') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md hover:bg-blush-tint text-light-on-surface transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">admin_panel_settings</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-light-on-surface">Portal Admin</span>
                                <span class="font-body text-label-sm text-light-on-surface-variant">Akun petugas laboratorium</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main id="beranda" class="flex-1">
            <!-- Hero Section -->
            <section class="relative pt-6 pb-12 md:pt-8 md:pb-16">
                <!-- Decorative Botanical Motifs (non-interactive, matching Portal Mahasiswa) -->
                <div class="pointer-events-none select-none hidden md:block" aria-hidden="true">
                    <!-- Top-left clover -->
                    <svg class="w-9 h-9 text-clover-green opacity-80 absolute top-10 left-10" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                        <path d="M12 15.5v4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                    <!-- Top-center-left small leaf sprig -->
                    <svg class="w-7 h-7 text-clover-green opacity-65 absolute top-24 left-1/3" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 3C11 3 6 8 6 14c0 1.5.3 2.9.9 4.1 1.2.6 2.6.9 4.1.9 6 0 11-5 11-11 0-1.7-.4-3.3-1-4.8-.6-.1-1.3-.2-2-.2zM9.2 15.8c1.6-2.8 4-5.2 6.8-6.8-1.6 2.8-4 5.2-6.8 6.8z"></path>
                    </svg>
                    <!-- Top-right blossom -->
                    <svg class="w-14 h-14 absolute top-8 right-12 opacity-90" viewBox="0 0 64 64" fill="none">
                        <g stroke="#E9C7D1" stroke-width="1.5" fill="#FFFFFF">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>
                    <!-- Bottom-left small blossom -->
                    <svg class="w-10 h-10 absolute bottom-8 left-12 opacity-85" viewBox="0 0 64 64" fill="none">
                        <g stroke="#E9C7D1" stroke-width="1.5" fill="#FFFFFF">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>
                    <!-- Left sparkle -->
                    <svg class="w-4 h-4 text-blossom-gold absolute bottom-16 left-28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"></path>
                    </svg>
                    <!-- Top-right sparkle -->
                    <svg class="w-3.5 h-3.5 text-blossom-gold absolute top-28 right-28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"></path>
                    </svg>
                    <!-- Bottom-right clover -->
                    <svg class="w-7 h-7 text-clover-green opacity-75 absolute bottom-12 right-16" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                    </svg>
                </div>

                <div class="max-w-5xl mx-auto px-6 flex flex-col items-center text-center gap-7">
                    <!-- Centered Copy Block -->
                    <div class="flex flex-col items-center gap-3.5 max-w-2xl">
                        <!-- badge-status -->
                        <span role="status" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blush-tint text-light-on-secondary-container border border-blush-border font-label text-label-sm shadow-sm">
                            <span class="material-symbols-outlined text-label-lg text-light-primary" aria-hidden="true">eco</span>
                            <span>LAYANAN LABORATORIUM PTIK UNS</span>
                        </span>

                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
                            <span>Kelola fasilitas lab,</span>
                            <span class="text-light-primary underline decoration-blush-border decoration-4 underline-offset-8"> lebih mudah.</span>
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant max-w-xl text-pretty">
                            Inventra menyatukan informasi inventaris dan peminjaman Laboratorium Komputer PTIK UNS dalam satu layanan yang rapi, ramah, dan mudah diakses.
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                            <!-- button-primary -->
                            <a href="#layanan" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-[0_12px_28px_-8px_rgba(45,104,36,0.45)] hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                                <span>Buka layanan</span>
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                            </a>

                            <!-- button-secondary -->
                            <a href="#layanan" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-blush-tint hover:border-blush-border focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
                                <span>Jelajahi layanan</span>
                            </a>
                        </div>
                    </div>

                    <!-- Centered Illustration Below -->
                    <div class="w-full max-w-3xl relative">
                        <div class="relative rounded-xl bg-light-surface-container-lowest p-3.5 border border-blush-border/80 shadow-[0_28px_64px_-18px_rgba(243,184,200,0.62)]">
                            <div class="overflow-hidden rounded-lg bg-sage-tint/40">
                                <img src="{{ asset('images/landing-hero.png') }}" alt="Ilustrasi fasilitas Laboratorium Komputer PTIK UNS dengan perangkat monitor, server, dan status inventaris" class="w-full h-auto max-h-96 object-cover rounded-lg">
                            </div>
                            <!-- Subtle corner botanical seal -->
                            <div class="hidden sm:flex items-center justify-center w-11 h-11 rounded-full bg-blush-tint border border-blush-border shadow-sm absolute -bottom-4 -left-4" aria-hidden="true">
                                <svg class="w-5 h-5 text-light-primary" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="9.2" cy="8.8" r="3.4"></circle>
                                    <circle cx="14.8" cy="8.8" r="3.4"></circle>
                                    <circle cx="9.2" cy="14.4" r="3.4"></circle>
                                    <circle cx="14.8" cy="14.4" r="3.4"></circle>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Layanan Inventra Section -->
            <section id="layanan" class="relative py-16 md:py-20">
                <!-- Decorative Botanical Motifs -->
                <div class="pointer-events-none select-none hidden md:block" aria-hidden="true">
                    <svg class="w-11 h-11 absolute top-10 right-14 opacity-85" viewBox="0 0 64 64" fill="none">
                        <g stroke="#E9C7D1" stroke-width="1.5" fill="#FFFFFF">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>
                    <svg class="w-8 h-8 text-clover-green opacity-70 absolute bottom-10 left-10" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                        <path d="M12 15.5v4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                    <svg class="w-3.5 h-3.5 text-blossom-gold absolute bottom-16 right-24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"></path>
                    </svg>
                </div>

                <div class="max-w-6xl mx-auto px-6 flex flex-col gap-10 relative">
                    <div class="flex flex-col gap-3 max-w-2xl">
                        <span class="font-label text-label-sm text-light-primary tracking-wider uppercase">LAYANAN INVENTRA</span>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                            Kebutuhan laboratorium dalam satu tempat
                        </h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            Temukan informasi alat, ajukan peminjaman, dan pantau prosesnya melalui portal sesuai peran Anda.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                        <!-- Card 1 -->
                        <!-- card-elevated -->
                        <article class="h-full relative overflow-hidden flex flex-col gap-4 p-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-[0_16px_38px_-14px_rgba(243,184,200,0.42)] hover:-translate-y-1 hover:border-light-primary/50 transition-transform duration-state-change">
                            <div class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-sage-tint/70" aria-hidden="true"></div>
                            <div class="relative w-12 h-12 rounded-md bg-sage-tint text-light-primary flex items-center justify-center border border-light-outline-variant">
                                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">inventory_2</span>
                            </div>
                            <header class="relative flex flex-col gap-1">
                                <h3 class="font-headline text-title-lg text-light-on-surface">Data inventaris</h3>
                            </header>
                            <div class="relative">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Lihat katalog alat dan informasi ketersediaan inventaris laboratorium secara langsung.
                                </p>
                            </div>
                        </article>

                        <!-- Card 2 -->
                        <!-- card-elevated -->
                        <article class="h-full relative overflow-hidden flex flex-col gap-4 p-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-[0_16px_38px_-14px_rgba(243,184,200,0.42)] hover:-translate-y-1 hover:border-blush-border transition-transform duration-state-change">
                            <div class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-blush-tint/80" aria-hidden="true"></div>
                            <div class="relative w-12 h-12 rounded-md bg-blush-tint text-light-secondary flex items-center justify-center border border-blush-border">
                                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">event_available</span>
                            </div>
                            <header class="relative flex flex-col gap-1">
                                <h3 class="font-headline text-title-lg text-light-on-surface">Peminjaman alat</h3>
                            </header>
                            <div class="relative">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Kirim pengajuan peminjaman alat dengan tanggal dan kebutuhan praktikum yang jelas.
                                </p>
                            </div>
                        </article>

                        <!-- Card 3 -->
                        <!-- card-elevated -->
                        <article class="h-full relative overflow-hidden flex flex-col gap-4 p-7 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-[0_16px_38px_-14px_rgba(243,184,200,0.42)] hover:-translate-y-1 hover:border-light-primary/50 transition-transform duration-state-change">
                            <div class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-sage-tint/70" aria-hidden="true"></div>
                            <div class="relative w-12 h-12 rounded-md bg-sage-tint text-light-primary flex items-center justify-center border border-light-outline-variant">
                                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">assignment_turned_in</span>
                            </div>
                            <header class="relative flex flex-col gap-1">
                                <h3 class="font-headline text-title-lg text-light-on-surface">Status dan riwayat</h3>
                            </header>
                            <div class="relative">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Pantau persetujuan admin dan riwayat peminjaman langsung dari portal mahasiswa.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Tiga Langkah Untuk Mulai Section -->
            <section id="cara-akses" class="relative py-16 md:py-20">
                <!-- Decorative Botanical Motifs -->
                <div class="pointer-events-none select-none hidden md:block" aria-hidden="true">
                    <svg class="w-9 h-9 text-clover-green opacity-70 absolute top-12 left-8" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 3C11 3 6 8 6 14c0 1.5.3 2.9.9 4.1 1.2.6 2.6.9 4.1.9 6 0 11-5 11-11 0-1.7-.4-3.3-1-4.8-.6-.1-1.3-.2-2-.2zM9.2 15.8c1.6-2.8 4-5.2 6.8-6.8-1.6 2.8-4 5.2-6.8 6.8z"></path>
                    </svg>
                    <svg class="w-12 h-12 absolute bottom-10 left-16 opacity-85" viewBox="0 0 64 64" fill="none">
                        <g stroke="#E9C7D1" stroke-width="1.5" fill="#FFFFFF">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>
                    <svg class="w-7 h-7 text-clover-green opacity-75 absolute top-16 right-12" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                    </svg>
                </div>

                <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start relative">
                    <div class="lg:col-span-5 flex flex-col gap-4">
                        <span class="font-label text-label-sm text-light-secondary tracking-wider uppercase">MULAI MENGGUNAKAN INVENTRA</span>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                            Tiga langkah untuk mulai
                        </h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            Pilih portal yang sesuai, lalu gunakan layanan laboratorium yang tersedia untuk akun Anda.
                        </p>
                        <div class="pt-2">
                            <div class="inline-flex items-center gap-2.5 px-4 py-3 rounded-lg bg-light-surface-container-lowest border border-blush-border/80 shadow-sm">
                                <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">verified_user</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">
                                    Mahasiswa masuk cukup dengan Nama &amp; NIM terdaftar.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 relative flex flex-col gap-4">
                        <!-- Step 1 -->
                        <div class="relative flex items-start gap-4 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary/50 shadow-[0_12px_30px_-14px_rgba(243,184,200,0.38)] transition-colors duration-state-change">
                            <!-- badge-numeric -->
                            <span role="status" class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-full bg-sage-tint text-light-primary border border-light-outline-variant font-label text-label-md">
                                <span>1</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-headline text-title-md text-light-on-surface">Pilih peran</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Gunakan jalur admin untuk pengelolaan lab atau jalur mahasiswa untuk layanan katalog dan peminjaman.
                                </p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative flex items-start gap-4 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-blush-border shadow-[0_12px_30px_-14px_rgba(243,184,200,0.38)] transition-colors duration-state-change">
                            <!-- badge-numeric -->
                            <span role="status" class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-full bg-blush-tint text-light-on-secondary-container border border-blush-border font-label text-label-md">
                                <span>2</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-headline text-title-md text-light-on-surface">Masuk ke portal</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Admin masuk dengan akun pengelola. Mahasiswa masuk menggunakan nama lengkap dan NIM.
                                </p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative flex items-start gap-4 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary/50 shadow-[0_12px_30px_-14px_rgba(243,184,200,0.38)] transition-colors duration-state-change">
                            <!-- badge-numeric -->
                            <span role="status" class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-full bg-sage-tint text-light-primary border border-light-outline-variant font-label text-label-md">
                                <span>3</span>
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-headline text-title-md text-light-on-surface">Gunakan layanan</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Buka menu yang tersedia, lalu pantau proses peminjaman langsung dari portal.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ Section -->
            <section id="faq" class="relative py-16 md:py-20">
                <!-- Decorative Botanical Motifs -->
                <div class="pointer-events-none select-none hidden md:block" aria-hidden="true">
                    <!-- Top-left white 5-petal blossom -->
                    <svg class="w-12 h-12 absolute top-10 left-10 opacity-90" viewBox="0 0 64 64" fill="none">
                        <g stroke="#E9C7D1" stroke-width="1.5" fill="#FFFFFF">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>

                    <!-- Mid-left pink sakura blossom -->
                    <svg class="w-14 h-14 absolute top-1/2 -translate-y-1/2 left-16 opacity-90" viewBox="0 0 64 64" fill="none">
                        <g fill="#FDE8EE" stroke="#F3B8C8" stroke-width="1.4">
                            <path d="M32 10c4 0 7 6 6 12-3 2-9 2-12 0-1-6 2-12 6-12z"></path>
                            <path d="M52 24c1.2 3.8-3.6 8.5-9.6 9.4-2.8-2.2-4.6-7.9-3.6-11.4 5.4-2.8 12-1.8 13.2 2z"></path>
                            <path d="M44 48c-3.2 2.4-9.2-.6-11.8-6 1.2-3.3 6-6.9 9.7-7 4.4 4.2 5.3 10.6 2.1 13z"></path>
                            <path d="M20 48c-3.2-2.4-2.3-8.8 2.1-13 3.7.1 8.5 3.7 9.7 7-2.6 5.4-8.6 8.4-11.8 6z"></path>
                            <path d="M12 24c1.2-3.8 7.8-4.8 13.2-2 1 3.5-.8 9.2-3.6 11.4-6-.9-10.8-5.6-9.6-9.4z"></path>
                        </g>
                        <circle cx="32" cy="32" r="5" fill="#F2C94C"></circle>
                        <circle cx="32" cy="32" r="2" fill="#91475D"></circle>
                    </svg>

                    <!-- Bottom-left soft pink tulip with sage leaves -->
                    <svg class="w-12 h-14 absolute bottom-12 left-12 opacity-85" viewBox="0 0 48 56" fill="none">
                        <path d="M24 30v22" stroke="#7AB85C" stroke-width="2.5" stroke-linecap="round"></path>
                        <path d="M24 44c-6 0-11-4-12-10 6 0 11 4 12 10z" fill="#7AB85C"></path>
                        <path d="M24 46c6 0 11-4 12-10-6 0-11 4-12 10z" fill="#7AB85C"></path>
                        <path d="M14 16c0 9 4.5 15 10 15s10-6 10-15c0-4-2-7-4-9l-3 5-3-6-3 6-3-5c-2 2-4 5-4 9z" fill="#F8C8D6" stroke="#E88FA7" stroke-width="1.3"></path>
                    </svg>

                    <!-- Top-right white daisy / chamomile -->
                    <svg class="w-12 h-12 absolute top-14 right-14 opacity-90" viewBox="0 0 64 64" fill="none">
                        <g fill="#FFFFFF" stroke="#DDE5D5" stroke-width="1.2">
                            <ellipse cx="32" cy="14" rx="4.5" ry="10"></ellipse>
                            <ellipse cx="32" cy="50" rx="4.5" ry="10"></ellipse>
                            <ellipse cx="14" cy="32" rx="10" ry="4.5"></ellipse>
                            <ellipse cx="50" cy="32" rx="10" ry="4.5"></ellipse>
                            <ellipse cx="19" cy="19" rx="4.5" ry="9" transform="rotate(-45 19 19)"></ellipse>
                            <ellipse cx="45" cy="45" rx="4.5" ry="9" transform="rotate(-45 45 45)"></ellipse>
                            <ellipse cx="45" cy="19" rx="4.5" ry="9" transform="rotate(45 45 19)"></ellipse>
                            <ellipse cx="19" cy="45" rx="4.5" ry="9" transform="rotate(45 19 45)"></ellipse>
                        </g>
                        <circle cx="32" cy="32" r="6.5" fill="#F2C94C"></circle>
                    </svg>

                    <!-- Mid-right leaf sprig + small pink blossom -->
                    <svg class="w-8 h-8 text-clover-green opacity-70 absolute top-1/2 right-24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 3C11 3 6 8 6 14c0 1.5.3 2.9.9 4.1 1.2.6 2.6.9 4.1.9 6 0 11-5 11-11 0-1.7-.4-3.3-1-4.8-.6-.1-1.3-.2-2-.2zM9.2 15.8c1.6-2.8 4-5.2 6.8-6.8-1.6 2.8-4 5.2-6.8 6.8z"></path>
                    </svg>
                    <svg class="w-10 h-10 absolute top-44 right-10 opacity-85" viewBox="0 0 64 64" fill="none">
                        <g stroke="#F3B8C8" stroke-width="1.5" fill="#FDE8EE">
                            <circle cx="32" cy="17" r="10"></circle>
                            <circle cx="46" cy="27" r="10"></circle>
                            <circle cx="41" cy="44" r="10"></circle>
                            <circle cx="23" cy="44" r="10"></circle>
                            <circle cx="18" cy="27" r="10"></circle>
                        </g>
                        <circle cx="32" cy="32" r="6" fill="#F2C94C"></circle>
                    </svg>

                    <!-- Bottom-right clover + sparkle -->
                    <svg class="w-8 h-8 text-clover-green opacity-75 absolute bottom-14 right-16" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9.2" cy="8.8" r="3.4"></circle>
                        <circle cx="14.8" cy="8.8" r="3.4"></circle>
                        <circle cx="9.2" cy="14.4" r="3.4"></circle>
                        <circle cx="14.8" cy="14.4" r="3.4"></circle>
                        <path d="M12 15.5v4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                    <svg class="w-4 h-4 text-blossom-gold absolute bottom-28 left-28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"></path>
                    </svg>
                    <svg class="w-3.5 h-3.5 text-blossom-gold absolute top-28 right-32" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"></path>
                    </svg>
                </div>

                <div class="max-w-3xl mx-auto px-6 flex flex-col gap-8 relative">
                    <div class="text-center flex flex-col gap-2">
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                            Pertanyaan yang sering diajukan
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Informasi singkat seputar akses portal dan peminjaman alat laboratorium.
                        </p>
                    </div>

                    <!-- accordion-group -->
                    <div class="flex flex-col gap-3">
                        <details open class="group rounded-lg bg-light-surface-container-lowest border border-light-outline-variant open:border-blush-border shadow-[0_10px_28px_-14px_rgba(243,184,200,0.32)]">
                            <summary class="flex items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none font-headline text-title-md text-light-on-surface group-open:bg-blush-tint/40 rounded-t-lg">
                                <span>Bagaimana cara masuk ke Inventra?</span>
                                <span class="material-symbols-outlined accordion-chevron text-light-primary transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <div class="px-6 pb-5 pt-3">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Klik tombol <strong>Masuk</strong> di bagian atas, lalu pilih Admin atau Mahasiswa. Admin memakai akun pengelola, sedangkan mahasiswa masuk menggunakan nama dan NIM.
                                </p>
                            </div>
                        </details>

                        <details class="group rounded-lg bg-light-surface-container-lowest border border-light-outline-variant open:border-blush-border shadow-[0_10px_28px_-14px_rgba(243,184,200,0.22)]">
                            <summary class="flex items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none font-headline text-title-md text-light-on-surface group-open:bg-blush-tint/40 rounded-t-lg">
                                <span>Bagaimana cara mengajukan peminjaman alat?</span>
                                <span class="material-symbols-outlined accordion-chevron text-light-primary transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <div class="px-6 pb-5 pt-3">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Masuk sebagai mahasiswa, buka katalog, pilih alat yang tersedia, lalu isi jumlah, tanggal, dan waktu peminjaman pada formulir pengajuan.
                                </p>
                            </div>
                        </details>

                        <details class="group rounded-lg bg-light-surface-container-lowest border border-light-outline-variant open:border-blush-border shadow-[0_10px_28px_-14px_rgba(243,184,200,0.22)]">
                            <summary class="flex items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none font-headline text-title-md text-light-on-surface group-open:bg-blush-tint/40 rounded-t-lg">
                                <span>Di mana saya dapat melihat status peminjaman?</span>
                                <span class="material-symbols-outlined accordion-chevron text-light-primary transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <div class="px-6 pb-5 pt-3">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Buka menu Riwayat di portal mahasiswa. Di sana Anda dapat melihat pengajuan yang menunggu, disetujui, atau ditolak.
                                </p>
                            </div>
                        </details>

                        <details class="group rounded-lg bg-light-surface-container-lowest border border-light-outline-variant open:border-blush-border shadow-[0_10px_28px_-14px_rgba(243,184,200,0.22)]">
                            <summary class="flex items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none font-headline text-title-md text-light-on-surface group-open:bg-blush-tint/40 rounded-t-lg">
                                <span>Halaman atau informasi barang tidak tampil dengan benar. Apa yang harus dilakukan?</span>
                                <span class="material-symbols-outlined accordion-chevron text-light-primary transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <div class="px-6 pb-5 pt-3">
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    Muat ulang halaman dengan Ctrl + Shift + R. Jika informasi inventaris atau pengajuan tetap bermasalah, hubungi admin laboratorium.
                                </p>
                            </div>
                        </details>
                    </div>
                </div>
            </section>

            <!-- Bottom CTA Banner -->
            <section id="siap-mulai" class="py-10 pb-12">
                <div class="max-w-6xl mx-auto px-6">
                    <!-- card-action -->
                    <article class="relative overflow-hidden w-full p-8 md:p-12 rounded-xl bg-light-primary text-light-on-primary shadow-[0_24px_50px_-14px_rgba(45,104,36,0.38)] flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                        <!-- Subtle decorative botanical glow inside banner -->
                        <div class="pointer-events-none absolute -right-10 -top-10 w-56 h-56 rounded-full bg-blush-border/20" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -left-8 -bottom-12 w-44 h-44 rounded-full bg-light-primary-container/50" aria-hidden="true"></div>
                        <svg class="pointer-events-none absolute right-12 bottom-3 w-24 h-24 text-light-on-primary opacity-10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <circle cx="9.2" cy="8.8" r="3.4"></circle>
                            <circle cx="14.8" cy="8.8" r="3.4"></circle>
                            <circle cx="9.2" cy="14.4" r="3.4"></circle>
                            <circle cx="14.8" cy="14.4" r="3.4"></circle>
                        </svg>

                        <div class="relative flex flex-col gap-3 max-w-lg">
                            <h2 class="font-headline text-headline-md text-light-on-primary text-balance">
                                Siap menggunakan Inventra?
                            </h2>
                            <p class="font-body text-body-lg text-light-on-primary-container text-pretty">
                                Masuk ke portal untuk melihat inventaris dan mengajukan peminjaman alat laboratorium.
                            </p>
                        </div>

                        <footer class="relative flex flex-wrap items-center gap-4">
                            <a href="{{ route('mahasiswa.login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-md bg-light-surface-container-lowest text-light-primary font-label text-label-lg shadow-sm hover:bg-blush-tint transition-colors duration-state-change">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                                <span>Masuk sebagai mahasiswa</span>
                            </a>
                            <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center px-5 py-3.5 rounded-md border border-light-on-primary-container/50 text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                                <span>Login admin</span>
                            </a>
                        </footer>
                    </article>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 border-t border-blush-border/80 bg-light-surface-container-lowest">
            <div class="max-w-6xl mx-auto px-6 py-7 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-light-primary inline-block" aria-hidden="true"></span>
                    <span class="font-headline text-label-lg text-light-on-surface">Inventra</span>
                    <span class="text-light-on-surface-variant" aria-hidden="true">·</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Laboratorium Komputer PTIK UNS</span>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    &copy; {{ date('Y') }} Inventra
                </p>
            </div>
        </footer>
    </div>

    <script>
        (function() {
            var btn = document.getElementById('login-menu-button');
            var menu = document.getElementById('login-dropdown');
            if (!btn || !menu) return;

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                var isHidden = menu.hasAttribute('hidden');
                if (isHidden) {
                    menu.removeAttribute('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                } else {
                    menu.setAttribute('hidden', '');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('click', function() {
                if (!menu.hasAttribute('hidden')) {
                    menu.setAttribute('hidden', '');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>


</body>

</html>