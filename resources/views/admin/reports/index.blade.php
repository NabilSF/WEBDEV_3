@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan Inventaris & Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
@endsection

@section('content')
    {{-- Tab laporan --}}
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'peminjaman' ? 'active fw-semibold' : '' }}"
               href="{{ route('admin.reports.index', ['tab' => 'peminjaman']) }}">
                <i class="bi bi-clipboard-data me-1"></i>Laporan Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'inventaris' ? 'active fw-semibold' : '' }}"
               href="{{ route('admin.reports.index', ['tab' => 'inventaris']) }}">
                <i class="bi bi-box-seam me-1"></i>Laporan Inventaris
            </a>
        </li>
    </ul>

    @if ($tab === 'peminjaman')
        {{-- ================= LAPORAN PEMINJAMAN ================= --}}
        <div class="inv-card mb-4">
            <div class="inv-card-header">
                <h2 class="h6 fw-bold mb-0 text-dark"><i class="bi bi-funnel me-2 text-primary"></i>Filter Riwayat Transaksi</h2>
            </div>
            <div class="inv-card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="peminjaman">

                    <div class="col-6 col-md-3 col-xl-2">
                        <label for="date_from" class="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                               class="form-control form-control-sm @error('date_from') is-invalid @enderror">
                        @error('date_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-6 col-md-3 col-xl-2">
                        <label for="date_to" class="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                               class="form-control form-control-sm @error('date_to') is-invalid @enderror">
                        @error('date_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="q" class="form-label small fw-semibold">Nama / NIM Peminjam</label>
                        <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: Anwar atau K3523..."
                               class="form-control form-control-sm @error('q') is-invalid @enderror">
                        @error('q')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="inventory_id" class="form-label small fw-semibold">Alat</label>
                        <select id="inventory_id" name="inventory_id" class="form-select form-select-sm @error('inventory_id') is-invalid @enderror">
                            <option value="">Semua alat</option>
                            @foreach ($inventoryOptions as $item)
                                <option value="{{ $item->id }}" @selected((string) ($filters['inventory_id'] ?? '') === (string) $item->id)>
                                    {{ $item->code }} — {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('inventory_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="status" class="form-label small fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                            <option value="">Semua status</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel-fill me-1"></i>Terapkan Filter</button>
                        <a href="{{ route('admin.reports.index', ['tab' => 'peminjaman']) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <a href="{{ route('admin.reports.export', \Illuminate\Support\Arr::except($filters, ['tab'])) }}" class="btn btn-sm btn-outline-success ms-auto">
                            <i class="bi bi-filetype-csv me-1"></i>Ekspor CSV
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Ringkasan hasil filter --}}
        <div class="row g-3 mb-4">
            @foreach ([
                ['Total Transaksi', $summary['transactions'], 'bi-receipt', 'navy'],
                ['Unit Dipinjam', $summary['borrowed_units'], 'bi-box-arrow-up-right', 'blue'],
                ['Unit Dikembalikan', $summary['returned_units'], 'bi-arrow-return-left', 'teal'],
                ['Kembali Rusak', $summary['damaged_units'], 'bi-exclamation-octagon', 'amber'],
            ] as [$label, $value, $icon, $tone])
                <div class="col-6 col-xl-3">
                    <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="inv-stat-label">{{ $label }}</div>
                            <div class="inv-stat-value">{{ $value }}</div>
                        </div>
                        <div class="inv-stat-icon {{ $tone }}"><i class="bi {{ $icon }}"></i></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="inv-card">
            <div class="inv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Transaksi</h2>
                <div class="d-flex flex-wrap gap-1">
                    @foreach ($statuses as $value => $label)
                        @if (($statusCounts[$value] ?? 0) > 0)
                            <span class="badge text-bg-light border text-muted">{{ $label }}: {{ $statusCounts[$value] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>

            @if ($loans->isNotEmpty())
                <div class="table-responsive">
                    <table class="table inv-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th class="text-center">Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Kembali Aktual</th>
                                <th>Status</th>
                                <th>Kondisi Setelah Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loans as $loan)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $loan) }}" class="text-decoration-none">
                                            <span class="inv-code-badge">{{ $loan->transactionCode() }}</span>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $loan->nama }}</div>
                                        <div class="text-muted small">NIM: {{ $loan->nim }}</div>
                                    </td>
                                    <td class="small">
                                        {{ $loan->inventory?->name ?? $loan->barang }}
                                        @if ($loan->inventory)
                                            <div class="text-muted">{{ $loan->inventory->code }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold">{{ $loan->jumlah ?? 1 }}</span>
                                        @if ($loan->returnedQuantity() > 0)
                                            <div class="text-muted small">kembali {{ $loan->returnedQuantity() }}</div>
                                        @endif
                                    </td>
                                    <td class="small text-nowrap">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</td>
                                    <td class="small text-nowrap">
                                        {{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}
                                        {{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }}
                                    </td>
                                    <td class="small text-nowrap">{{ $loan->lastReturnedAt()?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td>@include('partials.loan-status-badge', ['status' => $loan->status])</td>
                                    <td class="small text-muted">{{ $loan->returnConditionSummary() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($loans->hasPages())
                    <div class="px-3 py-2 border-top">{{ $loans->links() }}</div>
                @endif
            @else
                <div class="inv-empty-state py-4">
                    <div class="inv-empty-icon"><i class="bi bi-search"></i></div>
                    <h3 class="h6 fw-bold text-dark">Tidak ada transaksi yang cocok</h3>
                    <p class="small mb-0">Ubah atau reset filter untuk melihat data lain.</p>
                </div>
            @endif
        </div>
    @else
        {{-- ================= LAPORAN INVENTARIS ================= --}}
        <div class="inv-card mb-4">
            <div class="inv-card-header">
                <h2 class="h6 fw-bold mb-0 text-dark"><i class="bi bi-funnel me-2 text-primary"></i>Filter Inventaris</h2>
            </div>
            <div class="inv-card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                    <input type="hidden" name="tab" value="inventaris">

                    <div class="col-12 col-md-4">
                        <label for="inv_q" class="form-label small fw-semibold">Kode / Nama Alat</label>
                        <input type="search" id="inv_q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: PTIK-PC atau Router"
                               class="form-control form-control-sm @error('q') is-invalid @enderror">
                        @error('q')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="category_id" class="form-label small fw-semibold">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select form-select-sm @error('category_id') is-invalid @enderror">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-6 col-md-3">
                        <label for="condition" class="form-label small fw-semibold">Kondisi</label>
                        <select id="condition" name="condition" class="form-select form-select-sm @error('condition') is-invalid @enderror">
                            <option value="">Semua kondisi</option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition }}" @selected(($filters['condition'] ?? '') === $condition)>{{ $condition }}</option>
                            @endforeach
                        </select>
                        @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-funnel-fill"></i></button>
                        <a href="{{ route('admin.reports.index', ['tab' => 'inventaris']) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ([
                ['Jenis Alat', $summary['items'], 'bi-box-seam', 'navy'],
                ['Aset Fisik', $summary['units'], 'bi-cpu', 'blue'],
                ['Sedang Dipinjam', $summary['borrowed'], 'bi-box-arrow-up-right', 'amber'],
                ['Siap Dipinjam', $summary['available'], 'bi-check2-circle', 'teal'],
            ] as [$label, $value, $icon, $tone])
                <div class="col-6 col-xl-3">
                    <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="inv-stat-label">{{ $label }}</div>
                            <div class="inv-stat-value">{{ $value }}</div>
                        </div>
                        <div class="inv-stat-icon {{ $tone }}"><i class="bi {{ $icon }}"></i></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="inv-card">
            <div class="inv-card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0 text-dark"><i class="bi bi-table me-2 text-primary"></i>Stok per Alat</h2>
                <span class="text-muted small">Unit rusak: <strong class="text-danger">{{ $summary['damaged'] }}</strong></span>
            </div>

            @if ($inventories->isNotEmpty())
                <div class="table-responsive">
                    <table class="table inv-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th class="text-center">Aset</th>
                                <th class="text-center">Rusak</th>
                                <th class="text-center">Dipinjam</th>
                                <th class="text-center">Tersedia</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventories as $item)
                                <tr>
                                    <td><a href="{{ route('inventories.show', $item) }}" class="text-decoration-none"><span class="inv-code-badge">{{ $item->code }}</span></a></td>
                                    <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                    <td class="text-muted small">{{ $item->category?->name ?? '-' }}</td>
                                    <td class="text-muted small">{{ $item->location?->name ?? '-' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center text-danger">{{ $item->damagedQuantity() }}</td>
                                    <td class="text-center text-warning">{{ $item->reservedQuantity() }}</td>
                                    <td class="text-center fw-bold text-success">{{ $item->availableQuantity() }}</td>
                                    <td>@include('partials.condition-badge', ['condition' => $item->condition])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($inventories->hasPages())
                    <div class="px-3 py-2 border-top">{{ $inventories->links() }}</div>
                @endif
            @else
                <div class="inv-empty-state py-4">
                    <div class="inv-empty-icon"><i class="bi bi-search"></i></div>
                    <h3 class="h6 fw-bold text-dark">Tidak ada inventaris yang cocok</h3>
                    <p class="small mb-0">Ubah atau reset filter untuk melihat data lain.</p>
                </div>
            @endif
        </div>
    @endif
@endsection
