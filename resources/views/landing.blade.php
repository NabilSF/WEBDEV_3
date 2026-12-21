<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Inventra, layanan inventaris dan peminjaman Laboratorium Komputer PTIK UNS.">
    <title>Inventra | Layanan Laboratorium PTIK UNS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--navy:#123c68;--ink:#172b45;--muted:#66778b;--line:#e4eaf0;--green:#5b9650;--pink:#e9799a}
        *{box-sizing:border-box} body{margin:0;background:#fff;color:var(--ink);font-family:'Plus Jakarta Sans',system-ui,sans-serif}
        .topbar{height:78px;border-bottom:1px solid #edf0f4;background:#ffffffed;position:sticky;top:0;z-index:10;backdrop-filter:blur(12px)}
        .brand-mark{width:42px;height:42px;border-radius:14px;background:var(--navy);color:white;display:grid;place-items:center;font-size:1.15rem}
        .brand-name{font-weight:800;letter-spacing:-.04em;font-size:1.3rem;color:var(--navy)}
        .nav-link{font-size:.9rem;font-weight:600;color:#53657a}.nav-link:hover{color:var(--navy)}
        .btn-main{background:var(--navy);border-color:var(--navy);color:white;border-radius:10px;font-weight:700;padding:.75rem 1.1rem}.btn-main:hover{background:#0d2e52;color:white}
        .hero{position:relative;overflow:hidden;background:linear-gradient(115deg,#f3f7fc 0%,#f5f8fb 58%,#eff6ef 100%);padding:76px 0 72px}
        .hero:after{content:"";position:absolute;width:440px;height:440px;border-radius:50%;right:-170px;top:-195px;background:radial-gradient(circle,#a6c8e966,transparent 69%)}
        .hero-inner{position:relative;z-index:1}.eyebrow{display:inline-flex;align-items:center;gap:.55rem;color:#315e87;background:#e5eef8;border-radius:999px;padding:.45rem .8rem;font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;font-weight:800}
        .hero h1{font-size:clamp(2.5rem,5vw,4.2rem);line-height:1.09;letter-spacing:-.055em;font-weight:800;color:#143657;max-width:690px;margin:1.35rem 0 1.1rem}.hero h1 span{color:#65965a}
        .hero-copy{max-width:590px;color:#5b6d80;font-size:1.06rem;line-height:1.8}.hero-art{height:350px;border-radius:28px;background:linear-gradient(145deg,#173b63,#225b86 68%,#5a966c);position:relative;overflow:hidden;box-shadow:0 24px 60px #133c632b}
        .hero-art:before,.hero-art:after{content:"";position:absolute;border:1px solid #ffffff42;border-radius:50%;width:310px;height:310px;right:-45px;top:25px}.hero-art:after{width:205px;height:205px;right:8px;top:77px}
        .art-card{position:absolute;inset:16px 10px;display:grid;place-items:center}
        .art-card img{width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 18px 18px #09294b55)}
        .section-kicker{font-size:.75rem;text-transform:uppercase;letter-spacing:.12em;color:#70917c;font-weight:800}.section-title{font-weight:800;letter-spacing:-.04em;color:#173b63}
        .service-card{height:100%;border:1px solid var(--line);border-radius:18px;background:white;padding:25px;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}.service-card:hover{transform:translateY(-4px);box-shadow:0 17px 42px #173b6312;border-color:#c8d8e7}
        .service-icon{width:48px;height:48px;border-radius:15px;background:#eaf1f8;color:var(--navy);display:grid;place-items:center;font-size:1.25rem;margin-bottom:18px}.service-card:nth-child(2) .service-icon{background:#eef5ea;color:#56884b}.service-card:nth-child(3) .service-icon{background:#fff0f3;color:#c75e7e}
        .service-card h3{font-size:1.08rem;font-weight:800;color:#1a3858}.service-card p{color:var(--muted);font-size:.9rem;line-height:1.7;margin:0}
        .login-menu{min-width:310px;margin-top:12px!important;padding:15px!important;border:1px solid #ffffffc9;border-radius:22px;background:linear-gradient(145deg,#f7f9ef 0%,#dcf5e9 51%,#f7f8fc 100%);box-shadow:0 24px 60px #173b6326}
        .login-menu-title{color:#617287;font-size:.87rem;font-weight:800;padding:4px 8px 10px}
        .login-choice{display:flex;align-items:center;gap:12px;padding:9px 8px;border-radius:14px;color:#34475b;text-decoration:none;transition:background .18s ease,transform .18s ease}
        .login-choice+.login-choice{margin-top:4px}.login-choice:hover,.login-choice:focus-visible{background:#ffffffc9;color:#173b63;transform:translateX(2px)}
        .login-choice-icon{width:42px;height:42px;flex:0 0 42px;border-radius:14px;display:grid;place-items:center;background:#e5eef9;color:#37658c;font-size:1.08rem}
        .login-choice.student .login-choice-icon{background:#fae8f1;color:#9a5274}.login-choice-label{font-size:.96rem;font-weight:750}.login-choice-description{display:block;margin-top:2px;color:#778598;font-size:.73rem;font-weight:500}
        .login-choice-arrow{margin-left:auto;color:#8b9aab;font-size:.9rem}
        .step{display:flex;gap:15px}.step-no{flex:0 0 34px;height:34px;border-radius:50%;background:#e9f0f7;color:#245778;display:grid;place-items:center;font-weight:800;font-size:.85rem}.step h3{font-size:.96rem;font-weight:800;margin:2px 0 6px}.step p{font-size:.86rem;color:var(--muted);line-height:1.6;margin:0}
        .faq-section{background:#f4f7fa}.faq-wrap{max-width:880px}.faq-section .accordion-item{margin-bottom:11px;border:0;border-radius:16px!important;overflow:hidden;background:#fff}.faq-section .accordion-button{padding:18px 22px;border:0;border-radius:16px!important;background:#fff;color:#172b45;font-weight:750;box-shadow:none}.faq-section .accordion-button:not(.collapsed){background:#e7f0ff;color:#1764bf}.faq-section .accordion-body{padding:2px 22px 20px;background:#fff;color:#53657a;line-height:1.7}
        .closing-cta{background:#f4f7fa;padding:10px 0 58px}.closing-cta-panel{position:relative;isolation:isolate;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:28px;padding:38px 44px;border-radius:28px;background:linear-gradient(112deg,#117da2 0%,#118bb0 58%,#20acd0 100%);color:#fff}.closing-cta-panel:after{content:"";position:absolute;z-index:-1;width:320px;height:320px;right:65px;top:-135px;border-radius:50%;background:#a8eaff2b}.closing-cta h2{font-size:clamp(1.8rem,3vw,2.45rem);font-weight:800;letter-spacing:-.045em;margin-bottom:8px}.closing-cta p{margin:0;color:#e4f7ff}.cta-actions{display:flex;align-items:center;gap:24px;flex-shrink:0}.cta-primary{background:#fff;color:#12617e;border:0;border-radius:13px;padding:14px 22px;font-weight:750;text-decoration:none;white-space:nowrap}.cta-primary:hover{background:#eaf8fc;color:#104e69}.cta-secondary{color:#fff;font-weight:700;text-decoration:underline;text-underline-offset:5px;white-space:nowrap}.cta-secondary:hover{color:#d9f6ff}
        .footer{border-top:1px solid var(--line);color:#738194;font-size:.84rem}
        @media(max-width:767px){.hero{padding:56px 0}.hero-art{height:275px;margin-top:35px}.art-card{inset:35px 29px 35px 30px}.topbar{height:68px}.closing-cta{padding-bottom:40px}.closing-cta-panel{align-items:flex-start;flex-direction:column;padding:30px 25px}.cta-actions{flex-wrap:wrap;gap:18px}}
    </style>
</head>
<body>
    <header class="topbar d-flex align-items-center">
        <nav class="container d-flex align-items-center justify-content-between" aria-label="Navigasi utama">
            <a href="{{ route('landing') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark"><i class="bi bi-pc-display"></i></span><span class="brand-name">Inventra</span>
            </a>
            <div class="d-flex align-items-center gap-4">
                <a class="nav-link d-none d-md-inline" href="#layanan">Layanan</a>
                <a class="nav-link d-none d-md-inline" href="#cara-akses">Cara akses</a>
                <div class="dropdown">
                    <button class="btn btn-main dropdown-toggle" type="button" id="loginMenuButton" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk</button>
                    <div class="dropdown-menu dropdown-menu-end login-menu" aria-labelledby="loginMenuButton">
                        <div class="login-menu-title">Masuk sebagai</div>
                        <a class="login-choice admin" href="{{ route('admin.login') }}">
                            <span class="login-choice-icon"><i class="bi bi-shield-lock"></i></span>
                            <span><span class="login-choice-label">Admin</span><span class="login-choice-description">Pengelola laboratorium</span></span>
                            <i class="bi bi-arrow-right login-choice-arrow"></i>
                        </a>
                        <a class="login-choice student" href="{{ route('mahasiswa.login') }}">
                            <span class="login-choice-icon"><i class="bi bi-mortarboard"></i></span>
                            <span><span class="login-choice-label">Mahasiswa</span><span class="login-choice-description">Katalog dan peminjaman alat</span></span>
                            <i class="bi bi-arrow-right login-choice-arrow"></i>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-inner">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <span class="eyebrow"><i class="bi bi-grid-1x2-fill"></i> Layanan Laboratorium PTIK UNS</span>
                        <h1>Kelola fasilitas lab, <span>lebih mudah.</span></h1>
                        <p class="hero-copy">Inventra menyatukan informasi inventaris dan peminjaman Laboratorium Komputer PTIK UNS dalam satu layanan yang mudah diakses.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a class="btn btn-main" href="#layanan">Buka layanan <i class="bi bi-arrow-right ms-1"></i></a>
                            <a class="btn btn-outline-secondary rounded-3 fw-semibold px-3 py-2" href="#layanan">Jelajahi layanan</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="hero-art">
                            <div class="art-card">
                                <img src="{{ asset('images/landing-borrowable-items.svg') }}" alt="Ilustrasi vector PC, router, proyektor, webcam, serta perangkat crimping dan tester kabel yang dapat dipinjam">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="py-5 py-lg-6">
            <div class="container py-3">
                <div class="row align-items-end mb-4 g-3"><div class="col"><div class="section-kicker mb-2">Layanan Inventra</div><h2 class="section-title h2 mb-0">Kebutuhan laboratorium dalam satu tempat</h2></div><div class="col-lg-5"><p class="text-secondary mb-0">Temukan informasi alat, ajukan peminjaman, dan pantau prosesnya melalui portal sesuai peran Anda.</p></div></div>
                <div class="row g-3">
                    <div class="col-md-4"><article class="service-card"><div class="service-icon"><i class="bi bi-box-seam"></i></div><h3>Data inventaris</h3><p>Lihat katalog alat dan informasi ketersediaan inventaris laboratorium.</p></article></div>
                    <div class="col-md-4"><article class="service-card"><div class="service-icon"><i class="bi bi-calendar2-check"></i></div><h3>Peminjaman alat</h3><p>Kirim pengajuan peminjaman alat dengan tanggal dan kebutuhan yang jelas.</p></article></div>
                    <div class="col-md-4"><article class="service-card"><div class="service-icon"><i class="bi bi-clipboard2-data"></i></div><h3>Status dan riwayat</h3><p>Pantau persetujuan admin dan riwayat peminjaman dari portal mahasiswa.</p></article></div>
                </div>
            </div>
        </section>

        <section id="cara-akses" class="py-5">
            <div class="container py-3">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5"><div class="section-kicker mb-2">Mulai menggunakan Inventra</div><h2 class="section-title h2 mb-3">Tiga langkah untuk mulai</h2><p class="text-secondary mb-0">Pilih portal yang sesuai, lalu gunakan layanan laboratorium yang tersedia untuk akun Anda.</p></div>
                    <div class="col-lg-7"><div class="d-grid gap-4">
                        <div class="step"><span class="step-no">1</span><div><h3>Pilih peran</h3><p>Gunakan jalur admin untuk pengelolaan lab atau jalur mahasiswa untuk layanan katalog dan peminjaman.</p></div></div>
                        <div class="step"><span class="step-no">2</span><div><h3>Masuk ke portal</h3><p>Admin masuk dengan akun pengelola. Mahasiswa masuk menggunakan nama dan NIM.</p></div></div>
                        <div class="step"><span class="step-no">3</span><div><h3>Gunakan layanan</h3><p>Buka menu yang tersedia, lalu pantau proses peminjaman langsung dari portal.</p></div></div>
                    </div></div>
                </div>
            </div>
        </section>

        <section id="faq" class="faq-section py-5">
            <div class="container py-3">
                <h2 class="section-title h2 text-center mb-4">Pertanyaan yang sering diajukan</h2>
                <div class="accordion faq-wrap mx-auto" id="inventraFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-heading-login">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-login" aria-expanded="true" aria-controls="faq-login">Bagaimana cara masuk ke Inventra?</button>
                        </h3>
                        <div id="faq-login" class="accordion-collapse collapse show" aria-labelledby="faq-heading-login" data-bs-parent="#inventraFaq">
                            <div class="accordion-body">Klik tombol <strong>Masuk</strong> di bagian atas, lalu pilih Admin atau Mahasiswa. Admin memakai akun pengelola, sedangkan mahasiswa masuk menggunakan nama dan NIM.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-heading-loan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-loan" aria-expanded="false" aria-controls="faq-loan">Bagaimana cara mengajukan peminjaman alat?</button>
                        </h3>
                        <div id="faq-loan" class="accordion-collapse collapse" aria-labelledby="faq-heading-loan" data-bs-parent="#inventraFaq">
                            <div class="accordion-body">Masuk sebagai mahasiswa, buka katalog, pilih alat yang tersedia, lalu isi jumlah, tanggal, dan waktu peminjaman pada formulir pengajuan.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-heading-status">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-status" aria-expanded="false" aria-controls="faq-status">Di mana saya dapat melihat status peminjaman?</button>
                        </h3>
                        <div id="faq-status" class="accordion-collapse collapse" aria-labelledby="faq-heading-status" data-bs-parent="#inventraFaq">
                            <div class="accordion-body">Buka menu Riwayat di portal mahasiswa. Di sana Anda dapat melihat pengajuan yang menunggu, disetujui, atau ditolak.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-heading-help">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-help" aria-expanded="false" aria-controls="faq-help">Halaman atau informasi barang tidak tampil dengan benar. Apa yang harus dilakukan?</button>
                        </h3>
                        <div id="faq-help" class="accordion-collapse collapse" aria-labelledby="faq-heading-help" data-bs-parent="#inventraFaq">
                            <div class="accordion-body">Muat ulang halaman dengan Ctrl + Shift + R. Jika informasi inventaris atau pengajuan tetap bermasalah, hubungi admin laboratorium.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="closing-cta">
            <div class="container">
                <div class="closing-cta-panel">
                    <div>
                        <h2>Siap menggunakan Inventra?</h2>
                        <p>Masuk ke portal untuk melihat inventaris dan mengajukan peminjaman alat laboratorium.</p>
                    </div>
                    <div class="cta-actions">
                        <a class="cta-primary" href="{{ route('mahasiswa.login') }}">Masuk sebagai mahasiswa</a>
                        <a class="cta-secondary" href="{{ route('admin.login') }}">Login admin</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="footer py-4"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span><strong class="text-dark">Inventra</strong> · Laboratorium Komputer PTIK UNS</span><span>&copy; {{ date('Y') }} Inventra</span></div></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
