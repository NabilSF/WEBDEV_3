@extends('layouts.mahasiswa')

@section('title', 'Riwayat Peminjaman')
@section('page_title', 'Riwayat Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Riwayat</li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <p class="text-muted mb-0 small">
            Semua pengajuan peminjaman atas NIM <strong>{{ auth()->user()->nim }}</strong>.
        </p>
        <a href="{{ route('mahasiswa.loans.create') }}" class="btn btn-inv-primary">
            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman
        </a>
    </div>

    <div class="inv-card">
        <div class="inv-card-header">
            <form method="GET" action="{{ route('mahasiswa.history') }}" class="row g-2 align-items-center">
                <div class="col-8 col-md-4">
                    <select name="status" class="form-select" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">
                        <i class="bi bi-funnel me-1"></i>Terapkan
                    </button>
                    @if (request('status'))
                        <a href="{{ route('mahasiswa.history') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($loans->count() > 0)
            <div class="table-responsive">
                <table class="table inv-table">
                    <thead>
                        <tr>
                            <th>Diajukan</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td class="text-muted">{{ $loan->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="fw-semibold text-dark">{{ $loan->barang }}</td>
                                <td class="text-center">{{ $loan->jumlah ?? 1 }}</td>
                                <td class="text-muted">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</td>
                                <td class="text-muted">
                                    {{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }}
                                </td>
                                <td>
                                    @include('mahasiswa.partials.loan-status-badge', ['status' => $loan->status])
                                </td>
                                <td class="small {{ $loan->status === 'ditolak' ? 'text-danger' : 'text-muted' }}">
                                    {{ $loan->catatan_admin ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                <span>
                    Menampilkan <strong>{{ $loans->count() }}</strong> dari
                    <strong>{{ $loans->total() }}</strong> pengajuan
                </span>
                <div>{{ $loans->links() }}</div>
            </div>
        @else
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-clipboard"></i></div>
                <h2 class="h6 fw-bold text-dark">Belum ada riwayat</h2>
                <p class="small mb-3">
                    @if (request('status'))
                        Tidak ada pengajuan dengan status tersebut.
                    @else
                        Pengajuan peminjamanmu akan muncul di sini.
                    @endif
                </p>
            </div>
        @endif
    </div>
@endsection
