<header class="inv-topbar">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button type="button"
                class="btn btn-outline-secondary btn-sm d-lg-none"
                id="invSidebarToggle"
                aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="min-w-0">
            <h1 class="inv-topbar-title text-truncate">@yield('page_title', 'Dashboard')</h1>
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb inv-breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="inv-user-pill d-none sm-flex d-sm-inline-flex">
            <div class="inv-user-avatar">{{ collect(explode(' ', auth()->user()->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</div>
            <div class="lh-sm pe-1">
                <div class="fw-semibold text-dark" style="font-size: 0.82rem;">{{ auth()->user()->name }}</div>
                <div class="text-muted" style="font-size: 0.7rem;">Role: {{ auth()->user()->getRoleNames()->join(', ') }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-md-inline">Keluar</span>
            </button>
        </form>
    </div>
</header>
