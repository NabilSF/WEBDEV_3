@extends('layouts.mahasiswa')

@section('title', 'Katalog Alat')
@section('page_title', 'Katalog Alat Laboratorium')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Katalog Alat</li>
@endsection

@section('content')
    <div class="inv-card mb-4">
        <div class="inv-card-header">
            <form method="GET" action="{{ route('mahasiswa.catalog') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}"
                               class="form-control border-start-0"
                               placeholder="Cari kode, nama alat, atau kategori..."
                               aria-label="Cari alat">
                    </div>
                </div>

                <div class="col-8 col-md-3">
                    <select name="category_id" class="form-select" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy"><i class="bi bi-funnel me-1"></i>Cari</button>
                    @if (request('q') || request('category_id'))
                        <a href="{{ route('mahasiswa.catalog') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if ($inventories->count() > 0)
        <div class="row g-3">
            @foreach ($inventories as $item)
                @php
                    $availableQty = $item->availableQuantity();
                    $borrowable = $item->isBorrowable();
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="inv-card h-100 inv-catalog-card">
                        <div class="inv-card-body d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="inv-code-badge">{{ $item->code }}</span>
                                @include('partials.condition-badge', ['condition' => $item->condition])
                            </div>

                            <h2 class="h6 fw-bold text-dark mb-1">{{ $item->name }}</h2>
                            <p class="text-muted small mb-3 inv-clamp-2">{{ $item->description ?: 'Tidak ada deskripsi.' }}</p>

                            <div class="small text-muted mb-3">
                                <div><i class="bi bi-tag-fill text-primary me-1"></i>{{ $item->category?->name ?? '-' }}</div>
                                <div>
                                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $item->location?->name ?? '-' }}@if ($item->location?->room) &middot; {{ $item->location->room }}@endif
                                </div>
                                <div><i class="bi bi-boxes text-primary me-1"></i>{{ $availableQty }} tersedia dari {{ $item->quantity }} aset</div>
                            </div>

                            <div class="mt-auto">
                                @if ($borrowable)
                                    <a href="{{ route('mahasiswa.loans.create', ['inventory_id' => $item->id]) }}"
                                       class="btn btn-inv-primary btn-sm w-100">
                                        <i class="bi bi-clipboard-plus me-1"></i>Ajukan Peminjaman
                                    </a>
                                @else
                                    <button type="button" class="btn btn-light border btn-sm w-100" disabled>
                                        Belum bisa dipinjam
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 small text-muted">
            <span>Menampilkan <strong>{{ $inventories->count() }}</strong> dari <strong>{{ $inventories->total() }}</strong> alat</span>
            <div>{{ $inventories->links() }}</div>
        </div>
    @else
        <div class="inv-card">
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-box-seam"></i></div>
                <h2 class="h6 fw-bold text-dark">Alat tidak ditemukan</h2>
                <p class="small mb-3">Coba kata kunci atau kategori yang lain.</p>
                <a href="{{ route('mahasiswa.catalog') }}" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
            </div>
        </div>
    @endif
@endsection
