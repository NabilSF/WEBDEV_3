<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Mahasiswa — Inventra Lab PTIK UNS</title>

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
                <h1 class="h4 fw-bold mb-1">Pendaftaran Mahasiswa</h1>
                <p class="text-muted small mb-0">Inventra &mdash; Laboratorium Komputer PTIK UNS</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('mahasiswa.register.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim"
                           value="{{ old('nim') }}"
                           class="form-control @error('nim') is-invalid @enderror"
                           placeholder="Masukkan NIM" required>
                    @error('nim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Kampus</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@student.uns.ac.id" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Gunakan email resmi dengan domain @student.uns.ac.id.</div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-inv-primary w-100 py-2">
                    <i class="bi bi-person-plus me-1"></i>Daftar Akun
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top small text-muted">
                Sudah punya akun?
                <a href="{{ route('mahasiswa.login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
