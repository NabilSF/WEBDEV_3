<aside class="inv-sidebar" id="invSidebar" aria-label="Navigasi Mahasiswa">
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('mahasiswa.dashboard') }}" class="inv-sidebar-brand flex-grow-1">
            <div class="inv-brand-icon">
                @include('mahasiswa.partials.clover-icon')
            </div>
            <div>
                <div class="inv-brand-title">Inventra</div>
                <div class="inv-brand-subtitle">Portal Mahasiswa</div>
            </div>
        </a>
        <button type="button" class="btn btn-link text-white d-lg-none me-2" id="invSidebarClose" aria-label="Tutup menu">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    <nav class="inv-sidebar-nav">
        <div class="inv-nav-section">Menu Mahasiswa</div>

        <a href="{{ route('mahasiswa.dashboard') }}"
           class="inv-nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('mahasiswa.catalog') }}"
           class="inv-nav-link {{ request()->routeIs('mahasiswa.catalog') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            <span>Katalog Alat</span>
        </a>

        <a href="{{ route('mahasiswa.loans.create') }}"
           class="inv-nav-link {{ request()->routeIs('mahasiswa.loans.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-plus-fill"></i>
            <span>Ajukan Peminjaman</span>
        </a>

        <a href="{{ route('mahasiswa.history') }}"
           class="inv-nav-link {{ request()->routeIs('mahasiswa.history') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Peminjaman</span>
        </a>

        <a href="{{ route('mahasiswa.clearance') }}"
           class="inv-nav-link {{ request()->routeIs('mahasiswa.clearance*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check-fill"></i>
            <span>Surat Bebas Lab</span>
        </a>
    </nav>
</aside>
