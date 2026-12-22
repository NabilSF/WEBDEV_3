@extends('layouts.mahasiswa')

@section('title', 'Ajukan Peminjaman')
@section('page_title', 'Ajukan Peminjaman Alat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Ajukan Peminjaman</li>
@endsection

@section('content')
    <div class="mb-4">
        <p class="text-muted mb-0 small">
            Pilih alat yang tersedia dari inventaris laboratorium serta tentukan jumlah dan jadwal. Status awal pengajuan adalah <strong>Menunggu Persetujuan</strong>.
        </p>
    </div>

    <div class="inv-card">
        <div class="inv-card-header">
            <h2 class="h6 fw-bold mb-0 text-dark">
                <i class="bi bi-clipboard-plus me-2 text-primary"></i>Informasi Peminjaman
            </h2>
        </div>

        <div class="inv-card-body">
            <form action="{{ route('mahasiswa.loans.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    {{-- Nama dari akun mahasiswa --}}
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ auth()->user()->name }}"
                            class="form-control"
                            readonly
                        >
                    </div>

                    {{-- NIM dari akun mahasiswa --}}
                    <div class="col-md-6">
                        <label for="nim" class="form-label fw-semibold">NIM</label>
                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            value="{{ auth()->user()->nim }}"
                            class="form-control"
                            readonly
                        >
                    </div>

                    {{-- Pilih Alat dari Inventaris --}}
                    <div class="col-md-8">
                        <label for="inventory_id" class="form-label fw-semibold">Alat Laboratorium</label>
                        <select
                            id="inventory_id"
                            name="inventory_id"
                            class="form-select @error('inventory_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih alat yang tersedia --</option>
                            @foreach ($availableItems as $item)
                                <option value="{{ $item->id }}"
                                    {{ (string) old('inventory_id', $selectedInventoryId) === (string) $item->id ? 'selected' : '' }}>
                                    {{ $item->code }} &mdash; {{ $item->name }} (tersedia {{ $item->availableQuantity() }}/{{ $item->quantity }} unit)
                                </option>
                            @endforeach
                        </select>
                        @error('inventory_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($availableItems->isEmpty())
                            <div class="form-text text-danger">Saat ini belum ada alat berkondisi Baik dengan stok tersedia.</div>
                        @else
                            <div class="form-text">Hanya alat berkondisi <strong>Baik</strong> dengan stok tersedia yang dapat diajukan.</div>
                        @endif
                    </div>

                    {{-- Jumlah Unit --}}
                    <div class="col-md-4">
                        <label for="jumlah" class="form-label fw-semibold">Jumlah Unit</label>
                        <input
                            type="number"
                            id="jumlah"
                            name="jumlah"
                            min="1"
                            value="{{ old('jumlah', 1) }}"
                            class="form-control @error('jumlah') is-invalid @enderror"
                            required
                        >
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div class="col-md-12">
                        <label for="tanggal_peminjaman" class="form-label fw-semibold">Tanggal Peminjaman</label>
                        <input
                            type="date"
                            id="tanggal_peminjaman"
                            name="tanggal_peminjaman"
                            value="{{ old('tanggal_peminjaman') }}"
                            class="form-control @error('tanggal_peminjaman') is-invalid @enderror"
                            required
                        >
                        @error('tanggal_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jam Mulai --}}
                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                        <input
                            type="time"
                            id="jam_mulai"
                            name="jam_mulai"
                            value="{{ old('jam_mulai') }}"
                            class="form-control @error('jam_mulai') is-invalid @enderror"
                            required
                        >
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jam Selesai --}}
                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                        <input
                            type="time"
                            id="jam_selesai"
                            name="jam_selesai"
                            value="{{ old('jam_selesai') }}"
                            class="form-control @error('jam_selesai') is-invalid @enderror"
                            required
                        >
                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <a href="{{ route('mahasiswa.history') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat
                    </a>

                    <div class="d-flex gap-2">
                        <button type="reset" class="btn btn-light border">Reset</button>
                        <button type="submit" class="btn btn-inv-primary" @disabled($availableItems->isEmpty())>
                            <i class="bi bi-send me-1"></i>Ajukan Peminjaman
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
