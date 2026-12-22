<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Inventra Lab PTIK UNS</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Google Fonts: Nunito, mengikuti palet home Inventra --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Custom Inventra Stylesheet --}}
    <link href="{{ asset('css/inventra.css') }}" rel="stylesheet">
    {{-- Palet hijau, krem, dan pink dari halaman home --}}
    <link href="{{ asset('css/mahasiswa.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="theme-clover">
    <div class="inv-wrapper">
        {{-- Mobile Overlay --}}
        <div class="inv-sidebar-overlay" id="invSidebarOverlay"></div>

        {{-- Left Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Column --}}
        <div class="inv-main">
            {{-- Topbar --}}
            @include('partials.topbar')

            {{-- Main Content --}}
            <main class="inv-content">
                @include('partials.flash')
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} <strong>Inventra</strong> — Laboratorium Komputer PTIK UNS</span>
            </footer>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal --}}
    @include('partials.confirm-modal')

    {{-- Bootstrap 5 JS Bundle & Custom JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/inventra.js') }}"></script>
    @stack('scripts')
</body>
</html>
