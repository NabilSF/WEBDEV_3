@extends('layouts.app')

@section('title', 'Surat Bebas Laboratorium')
@section('page_title', 'Surat Bebas Laboratorium')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Mahasiswa</a></li>
    <li class="breadcrumb-item active">Surat Bebas Lab</li>
@endsection

@section('content')
    <div class="mb-3"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.students.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
    <div class="inv-card mb-4">
        <div class="inv-card-header"><h2 class="h6 fw-bold mb-0">{{ $student->name }} <span class="text-muted">({{ $student->nim }})</span></h2></div>
        <div class="inv-card-body">
            @if ($outstanding->isNotEmpty())
                <div class="alert alert-warning"><strong>Belum bebas laboratorium.</strong> Selesaikan atau tolak semua pengajuan aktif dan pastikan barang sudah dikembalikan.</div>
            @else
                <div class="alert alert-success">Tidak ada pengajuan aktif atau tanggungan peminjaman yang tercatat. Periksa riwayat sebelum menerbitkan.</div>
            @endif
            <div class="table-responsive"><table class="table table-sm align-middle">
                <thead><tr><th>Barang</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr><td>{{ $loan->inventory?->name ?? $loan->barang }}</td><td>{{ $loan->tanggal_peminjaman?->format('d/m/Y') ?? '-' }}</td><td>{{ \App\Support\MahasiswaLoanStatus::label($loan->status) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Belum ada riwayat peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
            @if ($outstanding->isEmpty())
                <form method="POST" action="{{ route('admin.clearance.issue', $student) }}" class="mt-3">
                    @csrf
                    <p class="form-text">Dengan menerbitkan surat, Anda mengonfirmasi bahwa riwayat dan tanggungan di atas telah diperiksa. Mahasiswa kemudian mengunduh template Word resmi dan mengisi kolom identitasnya.</p>
                    <button class="btn btn-inv-primary"><i class="bi bi-file-earmark-check me-1"></i>Konfirmasi bebas lab</button>
                </form>
            @endif
        </div>
    </div>

    <div class="inv-card">
        <div class="inv-card-header"><h2 class="h6 fw-bold mb-0">Riwayat Penerbitan</h2></div>
        @forelse ($letters as $letter)
            <div class="px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div><strong>{{ $letter->letter_number }}</strong><div class="small text-muted">{{ $letter->issued_at->format('d/m/Y H:i') }} oleh {{ $letter->issuer?->name ?? 'Admin' }}</div></div>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.clearance.download', $letter) }}"><i class="bi bi-download me-1"></i>Unduh template DOCX</a>
            </div>
        @empty
            <div class="p-4 text-muted small">Belum ada surat yang diterbitkan.</div>
        @endforelse
    </div>
@endsection
