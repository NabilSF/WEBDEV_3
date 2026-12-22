@extends('layouts.app')

@section('title', 'Pengembalian Alat')
@section('page_title', 'Pengembalian Alat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pengembalian</li>
@endsection

@section('content')
    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['label' => 'Peminjaman Aktif', 'value' => $summary['active_loans'], 'note' => 'Belum selesai', 'icon' => 'bi-clipboard-check', 'tone' => 'navy'],
                ['label' => 'Unit Masih Dipinjam', 'value' => $summary['outstanding_units'], 'note' => 'Belum dikembalikan', 'icon' => 'bi-box-arrow-up-right', 'tone' => 'amber'],
                ['label' => 'Pengembalian Hari Ini', 'value' => $summary['returns_today'], 'note' => 'Transaksi tercatat', 'icon' => 'bi-arrow-return-left', 'tone' => 'teal'],
                ['label' => 'Unit Kembali Rusak', 'value' => $summary['damaged_units'], 'note' => 'Tidak masuk stok siap pinjam', 'icon' => 'bi-exclamation-octagon', 'tone' => 'blue'],
            ];
        @endphp
        @foreach ($cards as $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="inv-stat-label">{{ $card['label'] }}</div>
                        <div class="inv-stat-value">{{ $card['value'] }}</div>
                        <div class="text-muted small mt-1">{{ $card['note'] }}</div>
                    </div>
                    <div class="inv-stat-icon {{ $card['tone'] }}">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Daftar peminjaman yang menunggu pengembalian --}}
    <div class="inv-card mb-4">
        <div class="inv-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1 text-dark">
                    <i class="bi bi-hourglass-split me-2 text-primary"></i>Menunggu Pengembalian
                </h2>
                <p class="text-muted small mb-0">Peminjaman yang alatnya masih berada di peminjam, diurutkan dari tanggal pinjam terlama.</p>
            </div>
            <form method="GET" action="{{ route('admin.returns.index') }}" class="d-flex gap-2">
                <input type="search" name="q" value="{{ $keyword }}" class="form-control form-control-sm"
                       placeholder="Cari nama, NIM, atau alat..." aria-label="Cari peminjaman">
                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>

        @if ($activeLoans->isNotEmpty())
            <div class="table-responsive">
                <table class="table inv-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th class="text-center">Dipinjam</th>
                            <th class="text-center">Kembali</th>
                            <th class="text-center">Sisa</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activeLoans as $loan)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->nama }}</div>
                                    <div class="text-muted small">NIM: {{ $loan->nim }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->inventory?->name ?? $loan->barang }}</div>
                                    @if ($loan->inventory)
                                        <span class="inv-code-badge">{{ $loan->inventory->code }}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $loan->jumlah ?? 1 }}</td>
                                <td class="text-center text-success fw-semibold">{{ $loan->returnedQuantity() }}</td>
                                <td class="text-center text-warning fw-bold">{{ $loan->outstandingQuantity() }}</td>
                                <td class="text-muted small">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</td>
                                <td>@include('partials.loan-status-badge', ['status' => $loan->status])</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-primary text-nowrap">
                                        <i class="bi bi-arrow-return-left me-1"></i>Catat Pengembalian
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($activeLoans->hasPages())
                <div class="px-3 py-2 border-top">
                    {{ $activeLoans->links() }}
                </div>
            @endif
        @else
            <div class="inv-empty-state py-4">
                <div class="inv-empty-icon"><i class="bi bi-check2-circle"></i></div>
                <h3 class="h6 fw-bold text-dark">
                    {{ $keyword !== '' ? 'Tidak ada peminjaman yang cocok' : 'Semua alat sudah dikembalikan' }}
                </h3>
                <p class="small mb-0">Peminjaman yang disetujui akan muncul di sini sampai seluruh unitnya kembali.</p>
            </div>
        @endif
    </div>

    {{-- Riwayat pengembalian terbaru --}}
    <div class="inv-card">
        <div class="inv-card-header d-flex align-items-center justify-content-between">
            <h2 class="h6 fw-bold mb-0 text-dark">
                <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pengembalian Terbaru
            </h2>
        </div>

        @if ($recentReturns->isNotEmpty())
            <div class="table-responsive">
                <table class="table inv-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Waktu Kembali</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th class="text-center">Jumlah</th>
                            <th>Kondisi</th>
                            <th>Catatan</th>
                            <th>Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentReturns as $return)
                            <tr>
                                <td class="small text-nowrap">{{ $return->returned_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.loans.show', $return->loan_id) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $return->loan?->nama ?? '-' }}
                                    </a>
                                    <div class="text-muted small">NIM: {{ $return->loan?->nim ?? '-' }}</div>
                                </td>
                                <td class="small">{{ $return->loan?->inventory?->name ?? $return->loan?->barang ?? '-' }}</td>
                                <td class="text-center fw-semibold">{{ $return->quantity }}</td>
                                <td>@include('partials.condition-badge', ['condition' => $return->condition])</td>
                                <td class="small text-muted">{{ $return->notes ?: '-' }}</td>
                                <td class="small text-muted">{{ $return->recorder?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="inv-empty-state py-4">
                <div class="inv-empty-icon"><i class="bi bi-inbox"></i></div>
                <h3 class="h6 fw-bold text-dark">Belum ada pengembalian</h3>
                <p class="small mb-0">Pengembalian yang dicatat dari halaman detail peminjaman akan tampil di sini.</p>
            </div>
        @endif
    </div>
@endsection
