
@extends('layouts.app')

@section('title', 'Form Peminjaman')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Form Peminjaman</h4>
        <p class="text-muted mb-0">
            Silakan lengkapi data untuk mengajukan peminjaman alat laboratorium.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clipboard-plus me-2"></i>
                Informasi Peminjaman
            </h6>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('loans.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Nama --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    {{-- NIM --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIM</label>
                        <input
                            type="text"
                            name="nim"
                            class="form-control"
                            placeholder="Masukkan NIM"
                            required
                        >
                    </div>

                    {{-- Tanggal --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Tanggal Peminjaman</label>
                        <input
                            type="date"
                            name="tanggal_peminjaman"
                            class="form-control"
                            required
                        >
                    </div>

                    {{-- Jam Mulai --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            required
                        >
                    </div>

                    {{-- Jam Selesai --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Selesai</label>
                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            required
                        >
                    </div>

                    {{-- Barang --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Barang yang Dipinjam</label>
                        <input
    type="text"
    name="barang"
    class="form-control"
    placeholder="Ketik nama barang yang ingin dipinjam"
    required
>
                        <small class="text-muted">
                            Pilihan barang sementara. Nantinya akan diambil dari data inventaris.
                        </small>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light border">
                        Reset
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>
                        Ajukan Peminjaman
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
