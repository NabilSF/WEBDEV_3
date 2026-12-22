@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    {{-- Hero --}}
    <div class="inv-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-25 text-white mb-2 px-2 py-1 fw-semibold">
                    <i class="bi bi-mortarboard-fill me-1"></i>NIM {{ auth()->user()->nim }}
                </span>
                <h2 class="h4 fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h2>
                <p class="mb-0 text-white-50 small">
                    Pantau status pengajuan peminjaman alat, lihat alat yang tersedia, dan ajukan peminjaman baru dari satu tempat.
                </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('mahasiswa.loans.create') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3 py-2">
                    <i class="bi bi-plus-circle-fill me-1"></i>Ajukan Peminjaman
                </a>
                <a href="{{ route('mahasiswa.catalog') }}" class="btn btn-outline-light btn-sm px-3 py-2">
                    <i class="bi bi-box-seam-fill me-1"></i>Lihat Katalog Alat
                </a>
            </div>
        </div>
    </div>

    {{-- KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Total Pengajuan</div>
                    <div class="inv-stat-value">{{ $stats['total'] }}</div>
                    <div class="text-muted small mt-1">Seluruh riwayat</div>
                </div>
                <div class="inv-stat-icon navy"><i class="bi bi-clipboard-data-fill"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Menunggu</div>
                    <div class="inv-stat-value">{{ $stats['menunggu'] }}</div>
                    <div class="text-muted small mt-1">Belum diproses petugas</div>
                </div>
                <div class="inv-stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Disetujui / Aktif</div>
                    <div class="inv-stat-value">{{ $stats['aktif'] }}</div>
                    <div class="text-muted small mt-1">Siap / sedang dipinjam</div>
                </div>
                <div class="inv-stat-icon teal"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Ditolak</div>
                    <div class="inv-stat-value">{{ $stats['ditolak'] }}</div>
                    <div class="text-muted small mt-1">Perlu diajukan ulang</div>
                </div>
                <div class="inv-stat-icon blue"><i class="bi bi-x-circle-fill"></i></div>
            </div>
        </div>
    </div>

    {{-- Ringkasan pengembalian yang dicatat admin --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Unit Belum Dikembalikan</div>
                    <div class="inv-stat-value">{{ $returnSummary['outstanding'] }}</div>
                    <div class="text-muted small mt-1">Dari peminjaman aktif</div>
                </div>
                <div class="inv-stat-icon amber"><i class="bi bi-box-arrow-up-right"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="inv-stat-card d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="inv-stat-label">Unit Sudah Dikembalikan</div>
                    <div class="inv-stat-value">{{ $returnSummary['returned'] }}</div>
                    <div class="text-muted small mt-1">Sesuai catatan petugas lab</div>
                </div>
                <div class="inv-stat-icon teal"><i class="bi bi-box-arrow-in-down-left"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            {{-- Jadwal terdekat --}}
            @if ($nextLoan)
                <div class="inv-card mb-4 inv-next-loan">
                    <div class="inv-card-body d-flex flex-wrap align-items-center gap-3">
                        <div class="inv-stat-icon teal"><i class="bi bi-calendar-check-fill"></i></div>
                        <div class="flex-grow-1">
                            <div class="inv-stat-label">Jadwal Peminjaman Terdekat</div>
                            <div class="fw-bold text-dark">{{ $nextLoan->barang }}</div>
                            <div class="text-muted small">
                                {{ \App\Support\MahasiswaLoanStatus::formatDateLocalized($nextLoan->tanggal_peminjaman) }}
                                &middot; {{ \App\Support\MahasiswaLoanStatus::formatTime($nextLoan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($nextLoan->jam_selesai) }} WIB
                            </div>
                        </div>
                        @include('mahasiswa.partials.loan-status-badge', ['status' => $nextLoan->status])
                    </div>
                </div>
            @endif

            {{-- Pengajuan terbaru --}}
            <div class="inv-card">
                <div class="inv-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Pengajuan Terbaru
                    </h2>
                    <a href="{{ route('mahasiswa.history') }}" class="btn btn-sm btn-light border fw-semibold">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if ($recentLoans->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table inv-table">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentLoans as $loan)
                                    <tr>
                                        <td class="fw-semibold text-dark">
                                            {{ $loan->barang }}
                                            <span class="text-muted fw-normal small">({{ $loan->jumlah ?? 1 }} unit)</span>
                                        </td>
                                        <td class="text-muted">{{ \App\Support\MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) }}</td>
                                        <td class="text-muted">{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }}</td>
                                        <td>@include('mahasiswa.partials.loan-status-badge', ['status' => $loan->status])</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="inv-empty-state">
                        <div class="inv-empty-icon"><i class="bi bi-clipboard"></i></div>
                        <h3 class="h6 fw-bold text-dark">Belum ada pengajuan</h3>
                        <p class="small mb-3">Kamu belum pernah mengajukan peminjaman dengan NIM ini.</p>
                        <a href="{{ route('mahasiswa.loans.create') }}" class="btn btn-inv-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-4">
            {{-- Alur peminjaman --}}
            <div class="inv-card mb-4">
                <div class="inv-card-header">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-signpost-split-fill me-2 text-primary"></i>Alur Peminjaman
                    </h2>
                </div>
                <div class="inv-card-body">
                    <ol class="inv-steps mb-0">
                        <li><strong>Pilih alat</strong><span>Cek ketersediaan di katalog.</span></li>
                        <li><strong>Ajukan</strong><span>Isi tanggal, jam, dan barang.</span></li>
                        <li><strong>Tunggu persetujuan</strong><span>Petugas lab memproses pengajuan.</span></li>
                        <li><strong>Ambil &amp; kembalikan</strong><span>Sesuai jadwal yang disetujui.</span></li>
                    </ol>
                </div>
            </div>

            {{-- Alat tersedia --}}
            <div class="inv-card">
                <div class="inv-card-header d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-box-seam-fill me-2 text-primary"></i>Alat Kondisi Baik
                    </h2>
                    <a href="{{ route('mahasiswa.catalog') }}" class="small fw-semibold text-decoration-none">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($availableItems as $item)
                        <a href="{{ route('mahasiswa.loans.create', ['inventory_id' => $item->id]) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2">
                            <div class="min-w-0">
                                <div class="fw-semibold text-dark text-truncate">{{ $item->name }}</div>
                                <div class="text-muted small">{{ $item->category?->name ?? '-' }}</div>
                            </div>
                            <span class="badge text-bg-light border flex-shrink-0">{{ $item->availableQuantity() }} tersedia</span>
                        </a>
                    @empty
                        <div class="p-3 text-muted small">Belum ada alat yang tersedia.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
