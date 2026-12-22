@extends('layouts.app')

@section('title', 'Manajemen Mahasiswa')
@section('page_title', 'Manajemen Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <p class="text-muted mb-0 small">Kelola akun mahasiswa yang dapat masuk ke portal dan mengajukan peminjaman.</p>
        <a href="{{ route('admin.students.create') }}" class="btn btn-inv-primary"><i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa</a>
    </div>

    <div class="inv-card">
        <div class="inv-card-header">
            <form method="GET" action="{{ route('admin.students.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="Cari nama atau NIM mahasiswa..." aria-label="Cari mahasiswa">
                    </div>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">Cari</button>
                    @if (request('q'))<a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
                </div>
                <div class="col text-md-end text-muted small">{{ $students->total() }} akun mahasiswa</div>
            </form>
        </div>

        @if ($students->isNotEmpty())
            <div class="table-responsive">
                <table class="table inv-table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Email Sistem</th>
                            <th class="text-center">Pengajuan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                <td><span class="badge text-bg-light border text-dark">{{ $student->nim }}</span></td>
                                <td class="text-muted small">{{ $student->email }}</td>
                                <td class="text-center"><span class="badge rounded-pill text-bg-light border text-dark">{{ $student->loans_count }}</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.clearance.show', $student) }}" class="btn btn-sm btn-outline-success" title="Surat bebas lab"><i class="bi bi-file-earmark-pdf"></i></a>
                                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-primary" title="Edit mahasiswa"><i class="bi bi-pencil-square"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#invDeleteModal" data-delete-url="{{ route('admin.students.destroy', $student) }}" data-delete-name="{{ $student->name }} ({{ $student->nim }})" data-delete-type="Akun mahasiswa" title="Hapus mahasiswa"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                <span>Menampilkan {{ $students->count() }} dari {{ $students->total() }} mahasiswa</span>
                <div>{{ $students->links() }}</div>
            </div>
        @else
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-people"></i></div>
                <h2 class="h6 fw-bold text-dark">{{ request('q') ? 'Mahasiswa tidak ditemukan' : 'Belum ada akun mahasiswa' }}</h2>
                <p class="small mb-3">{{ request('q') ? 'Coba kata kunci nama atau NIM lain.' : 'Tambahkan akun mahasiswa agar mereka dapat masuk dan mengajukan peminjaman.' }}</p>
                @if (! request('q'))
                    <a href="{{ route('admin.students.create') }}" class="btn btn-inv-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Tambah Mahasiswa</a>
                @endif
            </div>
        @endif
    </div>
@endsection
