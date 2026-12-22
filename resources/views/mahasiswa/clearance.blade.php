@extends('layouts.mahasiswa')

@section('title', 'Surat Bebas Laboratorium')
@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <h1 class="h3 fw-bold">Surat Bebas Laboratorium</h1>
            <p class="text-muted mb-0">Status surat dan riwayat tanggungan laboratorium Anda.</p>
        </div>

        @if ($letters->isNotEmpty())
            <div class="alert alert-success"><strong>Status bebas laboratorium Anda sudah dikonfirmasi admin.</strong> Unduh template Word resmi, lalu isi nama, NIM, alamat, nomor surat, dan tanggal sesuai arahan laboratorium.</div>
            <div class="card border-0 shadow-sm mb-4"><div class="card-body">
                @foreach ($letters as $letter)
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 {{ ! $loop->first ? 'border-top pt-3 mt-3' : '' }}">
                        <div><div class="fw-semibold">Nomor {{ $letter->letter_number }}</div><div class="small text-muted">Diterbitkan {{ $letter->issued_at->format('d/m/Y H:i') }}</div></div>
                        <a class="btn btn-primary" href="{{ route('mahasiswa.clearance.download', $letter) }}"><i class="bi bi-download me-1"></i>Unduh template DOCX</a>
                    </div>
                @endforeach
            </div></div>
        @elseif ($outstanding->isNotEmpty())
            <div class="alert alert-warning"><strong>Surat belum tersedia.</strong> Masih ada peminjaman atau pengajuan yang perlu diselesaikan. Setelah barang dikembalikan, admin perlu memeriksa riwayat dan menerbitkan surat.</div>
        @else
            <div class="alert alert-info">Tidak ada peminjaman aktif yang tercatat. Silakan hubungi admin laboratorium untuk pemeriksaan dan konfirmasi penerbitan surat.</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Peminjaman</div>
            <div class="table-responsive"><table class="table align-middle mb-0">
                <thead><tr><th class="ps-3">Barang</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr><td class="ps-3">{{ $loan->barang }}</td><td>{{ $loan->tanggal_peminjaman?->format('d/m/Y') ?? '-' }}</td><td>{{ \App\Support\MahasiswaLoanStatus::label($loan->status) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="ps-3 py-4 text-muted">Belum ada riwayat peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
@endsection
