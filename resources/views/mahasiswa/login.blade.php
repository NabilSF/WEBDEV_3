<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Mahasiswa — Inventra Lab PTIK UNS</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/mahasiswa.css') }}" rel="stylesheet">
</head>
<body class="theme-clover">
    <div class="inv-login-wrap">
        <div class="inv-login-card">
            <div class="text-center mb-4">
                <div class="inv-brand-icon mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.6rem;">
                    @include('mahasiswa.partials.clover-icon')
                </div>
                <h1 class="h4 fw-bold mb-1">Portal Mahasiswa</h1>
                <p class="text-muted small mb-0">Inventra &mdash; Laboratorium Komputer PTIK UNS</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('mahasiswa.authenticate') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                           value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap" autofocus>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim"
                           value="{{ old('nim') }}"
                           class="form-control @error('nim') is-invalid @enderror"
                           placeholder="Contoh: K3522001">
                    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Riwayat peminjaman ditampilkan berdasarkan NIM yang kamu masukkan.</div>
                </div>

                <button type="submit" class="btn btn-inv-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Dashboard
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top small text-muted">
                Petugas laboratorium? <a href="{{ route('dashboard') }}" class="text-decoration-none fw-semibold">Buka dashboard admin</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
