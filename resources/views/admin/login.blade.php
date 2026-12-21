<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin | Inventra</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:radial-gradient(ellipse at 15% 5%,#dceaff,transparent 42%),#f5f7fb;color:#132a47}
        .login-card{max-width:460px;border:1px solid #e3eaf3;border-radius:24px;box-shadow:0 24px 70px #102b4c16}
        .brand-icon{width:58px;height:58px;display:grid;place-items:center;border-radius:18px;background:#123c68;color:#fff;font-size:1.55rem}
        .btn-primary{background:#123c68;border-color:#123c68}
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <main class="container">
        <div class="card login-card mx-auto p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <div class="brand-icon mx-auto mb-3"><i class="bi bi-shield-lock-fill"></i></div>
                <div class="small text-uppercase fw-bold text-primary mb-2">Inventra · PTIK UNS</div>
                <h1 class="h3 fw-bold">Masuk Admin</h1>
                <p class="text-secondary mb-0">Kelola inventaris dan permintaan peminjaman laboratorium.</p>
            </div>
            @include('partials.flash')
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email">Email</label>
                    <input class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold" for="password">Kata sandi</label>
                    <input class="form-control form-control-lg" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary btn-lg w-100 fw-semibold" type="submit">Masuk ke dashboard <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
            <a class="text-center text-decoration-none small mt-4" href="{{ route('landing') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda Inventra</a>
        </div>
    </main>
</body>
</html>
