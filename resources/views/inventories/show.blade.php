@extends('layouts.app')

@section('title', 'Detail Inventaris')
@section('page_title', 'Detail Inventaris Alat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('inventories.index') }}">Inventaris</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $inventory->code }}</li>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="inv-card">
                <div class="inv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="inv-code-badge mb-1">{{ $inventory->code }}</span>
                        <h2 class="h5 fw-bold mb-0 text-dark mt-1">{{ $inventory->name }}</h2>
                    </div>
                    @include('partials.condition-badge', ['condition' => $inventory->condition])
                </div>
                <div class="inv-card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1">Kategori</div>
                                <div class="fw-semibold text-dark">
                                    <i class="bi bi-tag-fill text-primary me-1"></i>{{ $inventory->category->name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1">Lokasi Penyimpanan</div>
                                <div class="fw-semibold text-dark">
                                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $inventory->location->name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1">Jumlah Total</div>
                                <div class="fw-bold fs-5 text-dark">{{ $inventory->quantity }} <span class="fs-6 fw-normal text-muted">unit</span></div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1">Status Ketersediaan (UAS)</div>
                                <div class="small text-muted">
                                    <i class="bi bi-info-circle me-1"></i>Pelacakan stok dipinjam hadir pada tahap UAS
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="h6 fw-bold text-dark mb-2">Deskripsi &amp; Spesifikasi</h3>
                    <p class="text-muted mb-0">
                        {{ $inventory->description ?: 'Belum ada deskripsi tambahan untuk perangkat ini.' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="inv-card">
                <div class="inv-card-header">
                    <h2 class="h6 fw-bold mb-0 text-dark">Tindakan</h2>
                </div>
                <div class="inv-card-body d-grid gap-2">
                    <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-inv-primary">
                        <i class="bi bi-pencil-square me-1"></i>Edit Inventaris
                    </a>
                    <button type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#invDeleteModal"
                            data-delete-url="{{ route('inventories.destroy', $inventory->id) }}"
                            data-delete-name="{{ $inventory->code }} — {{ $inventory->name }}"
                            data-delete-type="Inventaris">
                        <i class="bi bi-trash me-1"></i>Hapus Inventaris
                    </button>
                    <hr class="my-2">
                    <a href="{{ route('inventories.index') }}" class="btn btn-light border">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
