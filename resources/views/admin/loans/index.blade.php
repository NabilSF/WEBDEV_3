@extends('layouts.app')

@section('title', 'Pengelolaan Peminjaman')
@section('page_title', 'Pengelolaan Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
@endsection

@section('content')
    {{-- KPI Ringkasan Peminjaman --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Total Pengajuan</div>
                    <div class="inv-stat-value">{{ $counts['total'] }}</div>
                </div>
                <div class="inv-stat-icon navy"><i class="bi bi-clipboard-data-fill"></i></div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Menunggu</div>
                    <div class="inv-stat-value">{{ $counts['menunggu'] }}</div>
                </div>
                <div class="inv-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Disetujui</div>
                    <div class="inv-stat-value">{{ $counts['disetujui'] }}</div>
                </div>
                <div class="inv-stat-icon teal"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Ditolak</div>
                    <div class="inv-stat-value">{{ $counts['ditolak'] }}</div>
                </div>
                <div class="inv-stat-icon blue"><i class="bi bi-x-circle-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="inv-card">
        <div class="inv-card-header">
            <form method="GET" action="{{ route('admin.loans.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}"
                               class="form-control border-start-0"
                               placeholder="Cari nama, NIM, kode, atau nama alat..."
                               aria-label="Cari pengajuan peminjaman">
                    </div>
                </div>

                <div class="col-8 col-md-3">
                    <select name="status" class="form-select" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-inv-navy">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    @if (request('q') || request('status'))
                        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($loans->count() > 0)
            <div class="table-responsive">
                <table class="table inv-table align-middle">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th class="text-center">Jumlah</th>
                            <th>Jadwal</th>
                            <th>Stok Tersedia</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->nama }}</div>
                                    <div class="text-muted small">NIM: {{ $loan->nim }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->inventory?->name ?? $loan->barang }}</div>
                                    @if ($loan->inventory)
                                        <span class="inv-code-badge">{{ $loan->inventory->code }}</span>
                                    @else
                                        <span class="badge text-bg-light border text-muted small">Teks bebas</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">{{ $loan->jumlah ?? 1 }}</td>
                                <td class="text-muted small">
                                    <div>{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</div>
                                    <div>{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }} WIB</div>
                                </td>
                                <td class="small">
                                    @if ($loan->inventory)
                                        <span class="fw-semibold {{ $loan->inventory->availableQuantity() > 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $loan->inventory->availableQuantity() }}
                                        </span>
                                        <span class="text-muted">/ {{ $loan->inventory->quantity }} unit</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @include('partials.loan-status-badge', ['status' => $loan->status])
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
                <span>Menampilkan <strong>{{ $loans->count() }}</strong> dari <strong>{{ $loans->total() }}</strong> pengajuan</span>
                <div>{{ $loans->links() }}</div>
            </div>
        @else
            <div class="inv-empty-state">
                <div class="inv-empty-icon"><i class="bi bi-clipboard-check"></i></div>
                <h2 class="h6 fw-bold text-dark">Belum ada pengajuan peminjaman</h2>
                <p class="small mb-0">
                    @if (request('q') || request('status'))
                        Tidak ada pengajuan yang cocok dengan filter pencarian.
                    @else
                        Pengajuan peminjaman dari Portal Mahasiswa akan muncul di sini.
                    @endif
                </p>
            </div>
        @endif
    </div>
@endsection
