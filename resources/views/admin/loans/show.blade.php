@extends('layouts.app')

@section('title', 'Detail Pengajuan Peminjaman')
@section('page_title', 'Detail Pengajuan Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.loans.index') }}">Peminjaman</a></li>
    <li class="breadcrumb-item active" aria-current="page">#{{ $loan->id }}</li>
@endsection

@section('content')
    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Peminjaman
        </a>
        @include('partials.loan-status-badge', ['status' => $loan->status])
    </div>

    <div class="row g-4">
        {{-- Informasi Pengajuan --}}
        <div class="col-12 col-lg-7">
            <div class="inv-card mb-4">
                <div class="inv-card-header d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-person-vcard me-2 text-primary"></i>Informasi Pengajuan #{{ $loan->id }}
                    </h2>
                    <span class="text-muted small">Diajukan {{ $loan->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
                </div>
                <div class="inv-card-body">
                    <dl class="row mb-0 g-2 small">
                        <dt class="col-sm-4 text-muted">Nama Mahasiswa</dt>
                        <dd class="col-sm-8 fw-semibold text-dark">{{ $loan->nama }}</dd>

                        <dt class="col-sm-4 text-muted">NIM</dt>
                        <dd class="col-sm-8 fw-semibold text-dark">{{ $loan->nim }}</dd>

                        <dt class="col-sm-4 text-muted">Alat Diajukan</dt>
                        <dd class="col-sm-8 fw-semibold text-dark">
                            {{ $loan->inventory?->name ?? $loan->barang }}
                            @if ($loan->inventory)
                                <span class="inv-code-badge ms-1">{{ $loan->inventory->code }}</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Jumlah Unit</dt>
                        <dd class="col-sm-8 fw-semibold text-dark">{{ $loan->jumlah ?? 1 }} unit</dd>

                        @if ($loan->returns->isNotEmpty() || $loan->isReturnable())
                            <dt class="col-sm-4 text-muted">Sudah Dikembalikan</dt>
                            <dd class="col-sm-8 fw-semibold text-success">{{ $loan->returnedQuantity() }} unit</dd>

                            <dt class="col-sm-4 text-muted">Sisa Pinjaman</dt>
                            <dd class="col-sm-8 fw-semibold {{ $loan->outstandingQuantity() > 0 ? 'text-warning' : 'text-dark' }}">{{ $loan->outstandingQuantity() }} unit</dd>
                        @endif

                        <dt class="col-sm-4 text-muted">Tanggal Pinjam</dt>
                        <dd class="col-sm-8 text-dark">
                            {{ \App\Support\MahasiswaLoanStatus::formatDateLocalized($loan->tanggal_peminjaman) }}
                        </dd>

                        <dt class="col-sm-4 text-muted">Jam Peminjaman</dt>
                        <dd class="col-sm-8 text-dark">
                            {{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_mulai) }}&ndash;{{ \App\Support\MahasiswaLoanStatus::formatTime($loan->jam_selesai) }} WIB
                        </dd>

                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">@include('partials.loan-status-badge', ['status' => $loan->status])</dd>

                        @if ($loan->approved_at)
                            <dt class="col-sm-4 text-muted">Disetujui Pada</dt>
                            <dd class="col-sm-8 text-dark">{{ $loan->approved_at->format('d/m/Y H:i') }}</dd>
                        @endif

                        @if ($loan->rejected_at)
                            <dt class="col-sm-4 text-muted">Ditolak Pada</dt>
                            <dd class="col-sm-8 text-dark">{{ $loan->rejected_at->format('d/m/Y H:i') }}</dd>
                        @endif

                        @if ($loan->catatan_admin)
                            <dt class="col-sm-4 text-muted">{{ $loan->status === 'ditolak' ? 'Alasan Penolakan' : 'Catatan Admin' }}</dt>
                            <dd class="col-sm-8 text-dark">{{ $loan->catatan_admin }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Status Inventaris Terkait --}}
            <div class="inv-card">
                <div class="inv-card-header">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-box-seam me-2 text-primary"></i>Ketersediaan Inventaris
                    </h2>
                </div>
                <div class="inv-card-body">
                    @if ($loan->inventory)
                        @php
                            $reserved = $loan->inventory->reservedQuantity();
                            $available = $loan->inventory->availableQuantity();
                        @endphp
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <div class="fw-bold text-dark">{{ $loan->inventory->name }}</div>
                                <div class="text-muted small">
                                    {{ $loan->inventory->category?->name ?? '-' }} &middot;
                                    {{ $loan->inventory->location?->name ?? '-' }}
                                </div>
                            </div>
                            @include('partials.condition-badge', ['condition' => $loan->inventory->condition])
                        </div>

                        <div class="row g-2 text-center">
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded bg-light">
                                    <div class="text-muted small">Aset Fisik</div>
                                    <div class="fw-bold fs-5 text-dark">{{ $loan->inventory->quantity }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded bg-light">
                                    <div class="text-muted small">Rusak</div>
                                    <div class="fw-bold fs-5 text-danger">{{ $loan->inventory->damagedQuantity() }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded bg-light">
                                    <div class="text-muted small">Sedang Dipinjam</div>
                                    <div class="fw-bold fs-5 text-warning">{{ $reserved }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded bg-light">
                                    <div class="text-muted small">Stok Tersedia</div>
                                    <div class="fw-bold fs-5 {{ $available >= ($loan->jumlah ?? 1) ? 'text-success' : 'text-danger' }}">{{ $available }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 small">
                            <a href="{{ route('inventories.show', $loan->inventory) }}" class="text-decoration-none fw-semibold">
                                Lihat detail inventaris <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Pengajuan ini tidak terhubung ke ID inventaris (data lama teks bebas: <strong>{{ $loan->barang }}</strong>), sehingga tidak dapat disetujui secara otomatis.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pengembalian (BL-09) --}}
            @if ($loan->returns->isNotEmpty())
                <div class="inv-card mt-4">
                    <div class="inv-card-header d-flex justify-content-between align-items-center">
                        <h2 class="h6 fw-bold mb-0 text-dark">
                            <i class="bi bi-arrow-return-left me-2 text-primary"></i>Riwayat Pengembalian
                        </h2>
                        <span class="badge text-bg-light border text-muted">{{ $loan->returns->count() }} kali</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table inv-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Waktu Kembali</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Kondisi</th>
                                    <th>Catatan</th>
                                    <th>Dicatat Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($loan->returns as $return)
                                    <tr>
                                        <td class="small text-nowrap">{{ $return->returned_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center fw-semibold">{{ $return->quantity }}</td>
                                        <td>@include('partials.condition-badge', ['condition' => $return->condition])</td>
                                        <td class="small text-muted">{{ $return->notes ?: '-' }}</td>
                                        <td class="small text-muted">{{ $return->recorder?->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- Panel Keputusan Admin --}}
        <div class="col-12 col-lg-5">
            @if ($loan->isPending())
                {{-- Form Setujui --}}
                <div class="inv-card mb-4">
                    <div class="inv-card-header">
                        <h2 class="h6 fw-bold mb-0 text-success">
                            <i class="bi bi-check-circle-fill me-2"></i>Setujui Pengajuan
                        </h2>
                    </div>
                    <div class="inv-card-body">
                        <p class="text-muted small mb-3">
                            Sistem akan memverifikasi kondisi alat (<strong>Baik</strong>) dan menghitung stok tersedia secara aman sebelum menyetujui.
                        </p>
                        <form method="POST" action="{{ route('admin.loans.approve', $loan) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="approve_catatan" class="form-label small fw-semibold">Catatan Admin (Opsional)</label>
                                <textarea id="approve_catatan" name="catatan_admin" rows="2"
                                          class="form-control form-control-sm"
                                          placeholder="Contoh: Ambil alat di ruang asisten lab 15 menit sebelum jadwal.">{{ old('catatan_admin') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100"
                                    @disabled(! $loan->inventory || ! $loan->inventory->isBorrowable() || $loan->inventory->availableQuantity() < ($loan->jumlah ?? 1))>
                                <i class="bi bi-check-lg me-1"></i>Setujui Peminjaman
                            </button>
                            @if ($loan->inventory && $loan->inventory->condition !== 'Baik')
                                <div class="form-text text-danger mt-2">
                                    Alat tidak dalam kondisi Baik ({{ $loan->inventory->condition }}).
                                </div>
                            @elseif ($loan->inventory && $loan->inventory->availableQuantity() < ($loan->jumlah ?? 1))
                                <div class="form-text text-danger mt-2">
                                    Stok tersedia ({{ $loan->inventory->availableQuantity() }}) kurang dari jumlah diminta ({{ $loan->jumlah ?? 1 }}).
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                {{-- Form Tolak --}}
                <div class="inv-card">
                    <div class="inv-card-header">
                        <h2 class="h6 fw-bold mb-0 text-danger">
                            <i class="bi bi-x-circle-fill me-2"></i>Tolak Pengajuan
                        </h2>
                    </div>
                    <div class="inv-card-body">
                        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" novalidate>
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="reject_catatan" class="form-label small fw-semibold">
                                    Alasan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea id="reject_catatan" name="catatan_admin" rows="3"
                                          class="form-control form-control-sm @error('catatan_admin') is-invalid @enderror"
                                          placeholder="Tuliskan alasan penolakan yang jelas untuk mahasiswa..."
                                          required>{{ old('catatan_admin') }}</textarea>
                                @error('catatan_admin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-x-lg me-1"></i>Tolak Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            @elseif ($loan->isReturnable())
                {{-- Form Pencatatan Pengembalian (BL-09) --}}
                <div class="inv-card">
                    <div class="inv-card-header">
                        <h2 class="h6 fw-bold mb-0 text-primary">
                            <i class="bi bi-arrow-return-left me-2"></i>Catat Pengembalian
                        </h2>
                    </div>
                    <div class="inv-card-body">
                        <p class="text-muted small mb-3">
                            Sisa pinjaman: <strong>{{ $loan->outstandingQuantity() }} unit</strong>.
                            Pengembalian sebagian diperbolehkan. Unit yang kembali rusak tidak dihitung sebagai stok siap pinjam.
                        </p>
                        <form method="POST" action="{{ route('admin.loans.returns.store', $loan) }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="return_quantity" class="form-label small fw-semibold">
                                    Jumlah Dikembalikan <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="return_quantity" name="quantity"
                                       min="1" max="{{ $loan->outstandingQuantity() }}"
                                       value="{{ old('quantity', $loan->outstandingQuantity()) }}"
                                       class="form-control form-control-sm @error('quantity') is-invalid @enderror">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="return_condition" class="form-label small fw-semibold">
                                    Kondisi Alat <span class="text-danger">*</span>
                                </label>
                                <select id="return_condition" name="condition"
                                        class="form-select form-select-sm @error('condition') is-invalid @enderror">
                                    @foreach (\App\Models\LoanReturn::CONDITIONS as $condition)
                                        <option value="{{ $condition }}" @selected(old('condition', 'Baik') === $condition)>{{ $condition }}</option>
                                    @endforeach
                                </select>
                                @error('condition')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="return_at" class="form-label small fw-semibold">
                                    Tanggal &amp; Waktu Kembali <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" id="return_at" name="returned_at"
                                       value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}"
                                       class="form-control form-control-sm @error('returned_at') is-invalid @enderror">
                                @error('returned_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="return_notes" class="form-label small fw-semibold">
                                    Catatan Kerusakan <span class="text-muted fw-normal">(wajib jika rusak)</span>
                                </label>
                                <textarea id="return_notes" name="notes" rows="2"
                                          class="form-control form-control-sm @error('notes') is-invalid @enderror"
                                          placeholder="Contoh: Kabel HDMI terkelupas di ujung konektor.">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check2-square me-1"></i>Simpan Pengembalian
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="inv-card">
                    <div class="inv-card-body text-center py-4">
                        <div class="mb-2">
                            @include('partials.loan-status-badge', ['status' => $loan->status])
                        </div>
                        <h2 class="h6 fw-bold text-dark mt-2">Pengajuan Sudah Diproses</h2>
                        <p class="text-muted small mb-0">
                            @if ($loan->status === \App\Support\MahasiswaLoanStatus::SELESAI)
                                Semua unit sudah dikembalikan. Riwayat pengembalian tercatat di sebelah kiri.
                            @else
                                Pengajuan ini tidak lagi berstatus menunggu persetujuan sehingga aksi setujui/tolak dinonaktifkan.
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
