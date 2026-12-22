<aside class="inv-sidebar" id="invSidebar" aria-label="Navigasi Utama">
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="inv-sidebar-brand flex-grow-1">
            <div class="inv-brand-icon">
                <i class="bi bi-pc-display"></i>
            </div>
            <div>
                <div class="inv-brand-title">Inventra</div>
                <div class="inv-brand-subtitle">Lab Komputer PTIK UNS</div>
            </div>
        </a>
        <button type="button" class="btn btn-link text-white d-lg-none me-2" id="invSidebarClose" aria-label="Tutup menu">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    <nav class="inv-sidebar-nav">
        <div class="inv-nav-section">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="inv-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('inventories.index') }}"
           class="inv-nav-link {{ request()->routeIs('inventories.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            <span>Inventaris Alat</span>
        </a>

        <a href="{{ route('categories.index') }}"
           class="inv-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i>
            <span>Kategori</span>
        </a>

        <a href="{{ route('locations.index') }}"
           class="inv-nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Lokasi Penyimpanan</span>
        </a>

        @php
            $pendingLoansCount = \App\Models\Loan::where('status', \App\Support\MahasiswaLoanStatus::MENUNGGU)->count();
        @endphp

        <a href="{{ route('admin.loans.index') }}"
           class="inv-nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check-fill"></i>
            <span>Peminjaman</span>
            @if ($pendingLoansCount > 0)
                <span class="badge bg-warning text-dark ms-auto rounded-pill">{{ $pendingLoansCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.students.index') }}"
           class="inv-nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Mahasiswa</span>
        </a>

        @php
            $activeLoansCount = \App\Models\Loan::whereIn('status', \App\Support\MahasiswaLoanStatus::ACTIVE)->count();
        @endphp

        <a href="{{ route('admin.returns.index') }}"
           class="inv-nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-return-left"></i>
            <span>Pengembalian</span>
            @if ($activeLoansCount > 0)
                <span class="badge bg-info text-dark ms-auto rounded-pill" title="Peminjaman yang alatnya belum kembali semua">{{ $activeLoansCount }}</span>
            @endif
        </a>

        <span class="inv-nav-link disabled" tabindex="-1" aria-disabled="true"
              data-bs-toggle="tooltip" data-bs-placement="right" title="Direncanakan pada milestone UAS">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
            <span class="inv-badge-soon">Segera</span>
        </span>
    </nav>
</aside>