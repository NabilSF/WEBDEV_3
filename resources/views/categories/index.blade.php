@extends('layouts.app')

@section('title', 'Kategori Inventaris')
@section('page_title', 'Kategori Inventaris')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Kategori</li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-0 small">
                Kelompokkan perangkat laboratorium agar pencarian dan pelaporan inventaris lebih terstruktur.
            </p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-inv-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>

    <div class="inv-card">
        {{-- Search Toolbar --}}
        <div class="inv-card-header">
            <form method="GET" action="{{ route('categories.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama atau deskripsi kategori..."
                               aria-label="Cari kategori">
                    </div>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">Cari</button>
                    @if (request('q'))
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col text-md-end text-muted small">
                    Menampilkan <strong>{{ count($categories) }}</strong> kategori
                </div>
            </form>
        </div>

        @if (count($categories) > 0)
            <div class="table-responsive">
                <table class="table inv-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 150px;">Jumlah Alat</th>
                            <th class="text-end" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $index => $category)
                            <tr>
                                <td class="text-muted">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $category->name }}</td>
                                <td class="text-muted">{{ $category->description ?: '—' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill text-bg-light border px-3 py-2 text-dark">
                                        {{ $category->inventories_count ?? 0 }} item
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit kategori">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if (($category->inventories_count ?? 0) > 0)
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    disabled
                                                    data-bs-toggle="tooltip"
                                                    title="Tidak dapat dihapus karena masih digunakan oleh {{ $category->inventories_count }} inventaris">
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#invDeleteModal"
                                                    data-delete-url="{{ route('categories.destroy', $category->id) }}"
                                                    data-delete-name="{{ $category->name }}"
                                                    data-delete-type="Kategori"
                                                    title="Hapus kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-tags"></i></div>
                <h2 class="h6 fw-bold text-dark">Kategori tidak ditemukan</h2>
                <p class="small mb-3">
                    @if (request('q'))
                        Tidak ada kategori yang cocok dengan kata kunci "{{ request('q') }}".
                    @else
                        Belum ada kategori yang tersimpan. Tambahkan kategori baru untuk mulai mengelompokkan inventaris.
                    @endif
                </p>
                @if (request('q'))
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Tampilkan Semua</a>
                @else
                    <a href="{{ route('categories.create') }}" class="btn btn-inv-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection
