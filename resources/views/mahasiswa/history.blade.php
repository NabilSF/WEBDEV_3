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

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div><div class="inv-stat-label">Unit Belum Dikembalikan</div><div class="inv-stat-value">{{ $returnSummary['outstanding'] }}</div><div class="text-muted small mt-1">Peminjaman aktif</div></div>
                <div class="inv-stat-icon amber"><i class="bi bi-box-arrow-up-right"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div><div class="inv-stat-label">Unit Sudah Dikembalikan</div><div class="inv-stat-value">{{ $returnSummary['returned'] }}</div><div class="text-muted small mt-1">Semua catatan pengembalian</div></div>
                <div class="inv-stat-icon teal"><i class="bi bi-box-arrow-in-down-left"></i></div>
            </div>
        </div>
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
                            <th class="text-center">Kembali / Sisa</th>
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
                                <td class="text-center small">{{ $loan->returnedQuantity() }} / {{ $loan->outstandingQuantity() }} unit</td>
                                <td class="text-muted">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</td>
                                <td class="text-muted">
                                    {{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }}
                                </td>
                                <td>
                                    @include('mahasiswa.partials.loan-status-badge', ['status' => $loan->status])
                                    @if ($loan->status === \App\Support\MahasiswaLoanStatus::SEBAGIAN)
                                        <div class="small text-warning-emphasis mt-1">Sisa {{ $loan->outstandingQuantity() }} unit</div>
                                    @endif
                                </td>
                                <td class="small {{ $loan->status === 'ditolak' ? 'text-danger' : 'text-muted' }}">
                                    {{ $loan->catatan_admin ?: '-' }}
                                </td>
                            </tr>
                            @if ($loan->returns->isNotEmpty())
                                <tr class="bg-light">
                                    <td colspan="8" class="px-4 py-3">
                                        <div class="small fw-bold text-dark mb-2"><i class="bi bi-arrow-return-left me-1"></i>Riwayat pengembalian yang dicatat admin</div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-borderless mb-0 small">
                                                <thead><tr><th>Waktu aktual</th><th>Jumlah</th><th>Kondisi</th><th>Catatan kerusakan</th><th>Dicatat oleh</th></tr></thead>
                                                <tbody>
                                                    @foreach ($loan->returns as $return)
                                                        <tr>
                                                            <td>{{ $return->returned_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                                            <td>{{ $return->quantity }} unit</td>
                                                            <td>{{ $return->condition }}</td>
                                                            <td>{{ $return->notes ?: '-' }}</td>
                                                            <td>{{ $return->recorder?->name ?? 'Admin lab' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endif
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
