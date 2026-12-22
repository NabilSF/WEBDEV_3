@php($editing = $student->exists)

@extends('layouts.app')

@section('title', $editing ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')
@section('page_title', $editing ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Mahasiswa</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="inv-card">
                <div class="inv-card-header d-flex align-items-center gap-2">
                    <i class="bi bi-person-vcard text-primary fs-5"></i>
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        {{ $editing ? 'Perbarui data mahasiswa' : 'Data mahasiswa baru' }}
                    </h2>
                </div>

                <div class="inv-card-body">
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Mahasiswa menggunakan email kampus dan password untuk masuk ke portal.
                        Registrasi akun dilakukan secara mandiri oleh mahasiswa.
                    </div>

                    <form method="POST" action="{{ $editing ? route('admin.students.update', $student) : route('admin.students.store') }}">
                        @csrf
                        @if ($editing)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama lengkap</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $student->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                maxlength="255"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nim" class="form-label fw-semibold">NIM</label>
                            <input
                                id="nim"
                                name="nim"
                                type="text"
                                value="{{ old('nim', $student->nim) }}"
                                class="form-control @error('nim') is-invalid @enderror"
                                maxlength="30"
                                required
                            >
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Gunakan huruf dan angka tanpa spasi.</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-inv-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                {{ $editing ? 'Simpan Perubahan' : 'Simpan Mahasiswa' }}
                            </button>

                            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
