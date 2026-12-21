<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventra — Pilih Akses | Lab Komputer PTIK UNS</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            color: #1e293b;
            background:
                radial-gradient(48rem 30rem at 8% 0%, rgba(29, 78, 216, 0.11), transparent 60%),
                radial-gradient(44rem 28rem at 96% 6%, rgba(91, 150, 80, 0.12), transparent 60%),
                radial-gradient(42rem 26rem at 84% 100%, rgba(233, 121, 154, 0.14), transparent 60%),
                #f4f6fa;
        }

        .landing-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.25rem;
        }

        .landing-container {
            width: 100%;
            max-width: 860px;
        }

        .landing-brand-icon {
            width: 56px;
            height: 56px;
            border-radius: 1rem;
            background: linear-gradient(135deg, #0f2a4a 0%, #1d4ed8 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            box-shadow: 0 12px 26px rgba(15, 42, 74, 0.22);
        }

        .access-card {
            background: #ffffff;
            border: 1px solid #e5e9f2;
            border-radius: 1.25rem;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 8px 24px rgba(15, 42, 74, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .access-card:hover,
        .access-card:focus-visible {
            transform: translateY(-4px);
            color: inherit;
            outline: none;
        }

        .access-card-admin:hover,
        .access-card-admin:focus-visible {
            border-color: #93c5fd;
            box-shadow: 0 16px 36px rgba(15, 42, 74, 0.14);
        }

        .access-card-mahasiswa:hover,
        .access-card-mahasiswa:focus-visible {
            border-color: #a9cf9e;
            box-shadow: 0 16px 36px rgba(91, 150, 80, 0.16);
        }

        .access-icon {
            width: 58px;
            height: 58px;
            border-radius: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            margin-bottom: 1.25rem;
        }

        .access-card-admin .access-icon {
            background: linear-gradient(135deg, #0f2a4a 0%, #1d4ed8 100%);
            color: #ffffff;
        }

        .access-card-mahasiswa .access-icon {
            background: linear-gradient(135deg, #5b9650 0%, #e9799a 100%);
            color: #ffffff;
        }

        .access-btn-admin {
            background-color: #0f2a4a;
            border-color: #0f2a4a;
            color: #ffffff;
            border-radius: 0.75rem;
            font-weight: 600;
        }

        .access-card-admin:hover .access-btn-admin {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .access-btn-mahasiswa {
            background-color: #5b9650;
            border-color: #5b9650;
            color: #ffffff;
            border-radius: 0.75rem;
            font-weight: 600;
        }

        .access-card-mahasiswa:hover .access-btn-mahasiswa {
            background-color: #4a8240;
            border-color: #4a8240;
            color: #ffffff;
        }

        .landing-footer {
            text-align: center;
            padding: 1.25rem;
            color: #64748b;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <main class="landing-main">
        <div class="landing-container">
            <div class="text-center mb-5">
                <div class="landing-brand-icon mb-3">
                    <i class="bi bi-pc-display"></i>
                </div>
                <h1 class="h2 fw-bold mb-2" style="color: #0f2a4a;">Inventra</h1>
                <p class="text-muted mb-1 fw-medium">Sistem Inventaris &amp; Peminjaman Laboratorium Komputer PTIK UNS</p>
                <p class="text-muted small mb-0">Silakan pilih jenis akses untuk melanjutkan.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6">
                    <a href="{{ route('dashboard') }}" class="access-card access-card-admin">
                        <div class="access-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2" style="color: #0f2a4a;">Admin</h2>
                        <p class="text-muted small mb-4">
                            Masuk ke dashboard pengelola untuk mengatur inventaris alat, kategori, dan lokasi penyimpanan laboratorium.
                        </p>
                        <div class="mt-auto">
                            <span class="btn access-btn-admin w-100 py-2">
                                Masuk ke Dashboard Admin <i class="bi bi-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6">
                    <a href="{{ route('mahasiswa.login') }}" class="access-card access-card-mahasiswa">
                        <div class="access-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2" style="color: #355a3b;">Mahasiswa</h2>
                        <p class="text-muted small mb-4">
                            Masuk dengan nama dan NIM untuk melihat katalog alat, mengajukan peminjaman, dan memantau riwayat peminjaman.
                        </p>
                        <div class="mt-auto">
                            <span class="btn access-btn-mahasiswa w-100 py-2">
                                Masuk Portal Mahasiswa <i class="bi bi-arrow-right ms-1"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="landing-footer">
        &copy; {{ date('Y') }} <strong>Inventra</strong> &mdash; Laboratorium Komputer PTIK UNS
    </footer>
</body>
</html>
