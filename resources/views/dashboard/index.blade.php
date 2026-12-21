@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Inventaris')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    {{-- Welcome Banner & Quick Actions --}}
    <div class="inv-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-25 text-white mb-2 px-2 py-1 fw-semibold">
                    <i class="bi bi-building me-1"></i>Laboratorium Komputer PTIK UNS
                </span>
                <h2 class="h4 fw-bold mb-1">Selamat Datang di Inventra</h2>
                <p class="mb-0 text-white-50 small">
                    Kelola data inventaris alat, kategori, lokasi penyimpanan, dan pantau kondisi perangkat laboratorium secara terpusat.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('inventories.create') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2">
                    <i class="bi bi-plus-circle-fill me-1"></i>Tambah Inventaris
                </a>
                <a href="{{ route('categories.create') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-tag-fill me-1"></i>Kategori Baru
                </a>
                <a href="{{ route('locations.create') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-geo-alt-fill me-1"></i>Lokasi Baru
                </a>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-people-fill me-1"></i>Mahasiswa
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Jenis Inventaris</div>
                    <div class="inv-stat-value">{{ $stats['total_inventories'] }}</div>
                    <div class="text-muted small mt-1">Item terdaftar</div>
                </div>
                <div class="inv-stat-icon navy">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Total Unit Alat</div>
                    <div class="inv-stat-value">{{ $stats['total_units'] }}</div>
                    <div class="text-muted small mt-1">Akumulasi seluruh stok</div>
                </div>
                <div class="inv-stat-icon blue">
                    <i class="bi bi-cpu-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Total Kategori</div>
                    <div class="inv-stat-value">{{ $stats['total_categories'] }}</div>
                    <div class="text-muted small mt-1">Kelompok perangkat</div>
                </div>
                <div class="inv-stat-icon teal">
                    <i class="bi bi-tags-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Lokasi Penyimpanan</div>
                    <div class="inv-stat-value">{{ $stats['total_locations'] }}</div>
                    <div class="text-muted small mt-1">Ruang &amp; rak lab</div>
                </div>
                <div class="inv-stat-icon amber">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Ringkasan Kondisi Alat --}}
        <div class="col-12 col-lg-4">
            <div class="inv-card h-100">
                <div class="inv-card-header d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-activity me-2 text-primary"></i>Ringkasan Kondisi Alat
                    </h2>
                    <span class="badge text-bg-light border text-muted">{{ $stats['total_inventories'] }} jenis</span>
                </div>
                <div class="inv-card-body">
                    @php
                        $totalItems = max($stats['total_inventories'], 1);
                        $conditionMeta = [
                            'Baik' => ['bar' => 'bg-success', 'icon' => 'bi-check-circle-fill text-success'],
                            'Rusak Ringan' => ['bar' => 'bg-warning', 'icon' => 'bi-exclamation-circle-fill text-warning'],
                            'Rusak Berat' => ['bar' => 'bg-danger', 'icon' => 'bi-x-octagon-fill text-danger'],
                            'Dalam Perbaikan' => ['bar' => 'bg-primary', 'icon' => 'bi-tools text-primary'],
                        ];
                    @endphp

                    @foreach ($conditionMeta as $label => $meta)
                        @php
                            $count = $conditionSummary[$label] ?? 0;
                            $percent = round(($count / $totalItems) * 100);
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1 small">
                                <span class="fw-semibold text-dark">
                                    <i class="bi {{ $meta['icon'] }} me-1"></i>{{ $label }}
                                </span>
                                <span class="text-muted">{{ $count }} item ({{ $percent }}%)</span>
                            </div>
                            <div class="progress" style="height: 8px;" role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar {{ $meta['bar'] }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach

                    <hr class="my-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('inventories.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-search me-1"></i>Telusuri Semua Inventaris
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Inventaris Terbaru --}}
        <div class="col-12 col-lg-8">
            <div class="inv-card h-100">
                <div class="inv-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Inventaris Terbaru
                    </h2>
                    <a href="{{ route('inventories.index') }}" class="btn btn-sm btn-light border fw-semibold">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if (count($recentInventories) > 0)
                    <div class="table-responsive">
                        <table class="table inv-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Alat</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th class="text-center">Unit</th>
                                    <th>Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentInventories as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('inventories.show', $item->id) }}" class="text-decoration-none">
                                                <span class="inv-code-badge">{{ $item->code }}</span>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('inventories.show', $item->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                {{ $item->name }}
                                            </a>
                                        </td>
                                        <td class="text-muted">{{ $item->category->name }}</td>
                                        <td class="text-muted">{{ $item->location->name }}</td>
                                        <td class="text-center fw-semibold">{{ $item->quantity }}</td>
                                        <td>
                                            @include('partials.condition-badge', ['condition' => $item->condition])
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="inv-empty-state">
                        <div class="inv-empty-icon"><i class="bi bi-inbox"></i></div>
                        <h3 class="h6 fw-bold text-dark">Belum ada data inventaris</h3>
                        <p class="small mb-3">Mulai tambahkan perangkat laboratorium pertama Anda.</p>
                        <a href="{{ route('inventories.create') }}" class="btn btn-inv-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Inventaris
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="inv-card mt-4">
        <div class="inv-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1 text-dark"><i class="bi bi-clipboard-check me-2 text-primary"></i>Peminjaman Terbaru</h2>
                <p class="text-muted small mb-0">Daftar mahasiswa yang mengajukan peminjaman alat.</p>
            </div>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-light border fw-semibold">Semua Peminjaman <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        @if ($recentLoans->isNotEmpty())
            <div class="table-responsive">
                <table class="table inv-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Alat</th>
                            <th class="text-center">Jumlah</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentLoans as $loan)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->nama }}</div>
                                    <div class="text-muted small">NIM: {{ $loan->nim }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $loan->inventory?->name ?? $loan->barang }}</div>
                                    @if ($loan->inventory)<span class="inv-code-badge">{{ $loan->inventory->code }}</span>@endif
                                </td>
                                <td class="text-center">{{ $loan->jumlah ?? 1 }}</td>
                                <td class="text-muted small">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}<br>{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }} WIB</td>
                                <td>@include('partials.loan-status-badge', ['status' => $loan->status])</td>
                                <td class="text-end"><a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i>Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="inv-empty-state py-4">
                <div class="inv-empty-icon"><i class="bi bi-clipboard-check"></i></div>
                <h3 class="h6 fw-bold text-dark">Belum ada peminjaman</h3>
                <p class="small mb-0">Pengajuan mahasiswa akan muncul di bagian ini.</p>
            </div>
        @endif
    </div>
@endsection
