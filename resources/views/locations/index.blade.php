@extends('layouts.app')

@section('title', 'Lokasi Penyimpanan')
@section('page_title', 'Lokasi Penyimpanan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Lokasi</li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-0 small">
                Daftar ruang laboratorium, lemari, dan rak penyimpanan alat di lingkungan PTIK UNS.
            </p>
        </div>
        <a href="{{ route('locations.create') }}" class="btn btn-inv-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
        </a>
    </div>

    <div class="inv-card">
        {{-- Search Toolbar --}}
        <div class="inv-card-header">
            <form method="GET" action="{{ route('locations.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama lokasi atau ruangan..."
                               aria-label="Cari lokasi">
                    </div>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">Cari</button>
                    @if (request('q'))
                        <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
                <div class="col text-md-end text-muted small">
                    Menampilkan <strong>{{ count($locations) }}</strong> lokasi
                </div>
            </form>
        </div>

        @if (count($locations) > 0)
            <div class="table-responsive">
                <table class="table inv-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Lokasi</th>
                            <th>Gedung / Ruang</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 150px;">Jumlah Alat</th>
                            <th class="text-end" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locations as $index => $location)
                            <tr>
                                <td class="text-muted">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-dark">
                                    <i class="bi bi-geo-alt text-primary me-1"></i>{{ $location->name }}
                                </td>
                                <td class="text-muted">{{ $location->room ?? '—' }}</td>
                                <td class="text-muted">{{ $location->description ?: '—' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill text-bg-light border px-3 py-2 text-dark">
                                        {{ $location->inventories_count ?? 0 }} item
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('locations.edit', $location->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit lokasi">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if (($location->inventories_count ?? 0) > 0)
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary"
                                                    disabled
                                                    data-bs-toggle="tooltip"
                                                    title="Tidak dapat dihapus karena masih digunakan oleh {{ $location->inventories_count }} inventaris">
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#invDeleteModal"
                                                    data-delete-url="{{ route('locations.destroy', $location->id) }}"
                                                    data-delete-name="{{ $location->name }}"
                                                    data-delete-type="Lokasi"
                                                    title="Hapus lokasi">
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
                <div class="inv-empty-icon"><i class="bi bi-geo-alt"></i></div>
                <h2 class="h6 fw-bold text-dark">Lokasi tidak ditemukan</h2>
                <p class="small mb-3">
                    @if (request('q'))
                        Tidak ada lokasi yang cocok dengan kata kunci "{{ request('q') }}".
                    @else
                        Belum ada data lokasi penyimpanan. Tambahkan lokasi ruang atau lemari lab terlebih dahulu.
                    @endif
                </p>
                @if (request('q'))
                    <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary btn-sm">Tampilkan Semua</a>
                @else
                    <a href="{{ route('locations.create') }}" class="btn btn-inv-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection
