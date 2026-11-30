@extends('layouts.app')

@section('title', 'Daftar Inventaris')
@section('page_title', 'Inventaris Alat Laboratorium')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Inventaris</li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-0 small">
                Kelola seluruh perangkat dan peralatan praktikum di Laboratorium Komputer PTIK UNS.
            </p>
        </div>
        <a href="{{ route('inventories.create') }}" class="btn btn-inv-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Inventaris
        </a>
    </div>

    <div class="inv-card">
        {{-- Search & Filter Toolbar --}}
        <div class="inv-card-header">
            <form method="GET" action="{{ route('inventories.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control border-start-0"
                               placeholder="Cari kode, nama alat, atau kategori..."
                               aria-label="Cari inventaris">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <select name="category_id" class="form-select" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <select name="condition" class="form-select" aria-label="Filter kondisi">
                        <option value="">Semua Kondisi</option>
                        @foreach ($conditions as $cond)
                            <option value="{{ $cond }}" {{ request('condition') === $cond ? 'selected' : '' }}>
                                {{ $cond }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">
                        <i class="bi bi-funnel me-1"></i>Terapkan
                    </button>
                    @if (request()->hasAny(['q', 'category_id', 'condition']) && (request('q') || request('category_id') || request('condition')))
                        <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if (count($inventories) > 0)
            <div class="table-responsive">
                <table class="table inv-table">
                    <thead>
                        <tr>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th class="text-center">Jumlah</th>
                            <th>Kondisi</th>
                            <th class="text-end" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inventories as $item)
                            <tr>
                                <td>
                                    <span class="inv-code-badge">{{ $item->code }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('inventories.show', $item->id) }}" class="fw-semibold text-dark text-decoration-none d-block">
                                        {{ $item->name }}
                                    </a>
                                    @if (!empty($item->description))
                                        <small class="text-muted text-truncate d-inline-block" style="max-width: 260px;">
                                            {{ $item->description }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $item->category->name }}</td>
                                <td class="text-muted">{{ $item->location->name }}</td>
                                <td class="text-center">
                                    <span class="fw-bold text-dark">{{ $item->quantity }}</span>
                                    <span class="text-muted small">unit</span>
                                </td>
                                <td>
                                    @include('partials.condition-badge', ['condition' => $item->condition])
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('inventories.show', $item->id) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Lihat detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('inventories.edit', $item->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit inventaris">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#invDeleteModal"
                                                data-delete-url="{{ route('inventories.destroy', $item->id) }}"
                                                data-delete-name="{{ $item->code }} — {{ $item->name }}"
                                                data-delete-type="Inventaris"
                                                title="Hapus inventaris">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                <span>Menampilkan <strong>{{ count($inventories) }}</strong> data inventaris</span>
                @if (is_object($inventories) && method_exists($inventories, 'links'))
                    <div>{{ $inventories->withQueryString()->links() }}</div>
                @endif
            </div>
        @else
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-box-seam"></i></div>
                <h2 class="h6 fw-bold text-dark">Data inventaris tidak ditemukan</h2>
                <p class="small mb-3">
                    @if (request('q') || request('category_id') || request('condition'))
                        Tidak ada inventaris yang sesuai dengan pencarian atau filter yang dipilih.
                    @else
                        Belum ada data inventaris yang tercatat. Tambahkan perangkat laboratorium pertama Anda.
                    @endif
                </p>
                @if (request('q') || request('category_id') || request('condition'))
                    <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
                @else
                    <a href="{{ route('inventories.create') }}" class="btn btn-inv-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Inventaris
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection
