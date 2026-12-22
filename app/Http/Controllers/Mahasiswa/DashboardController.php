<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Mengambil NIM dari akun mahasiswa yang sedang login
        $nim = (string) $request->user()->nim;

        // Mengambil data peminjaman berdasarkan NIM
        $loans = Loan::where('nim', $nim);

        // Statistik peminjaman mahasiswa
        $stats = [
            'total' => (clone $loans)->count(),
            'menunggu' => (clone $loans)
                ->where('status', MahasiswaLoanStatus::MENUNGGU)
                ->count(),
            'aktif' => (clone $loans)->whereIn('status', [
                MahasiswaLoanStatus::DISETUJUI,
                MahasiswaLoanStatus::DIPINJAM,
            ])->count(),
            'ditolak' => (clone $loans)
                ->where('status', MahasiswaLoanStatus::DITOLAK)
                ->count(),
        ];

        $activeLoans = (clone $loans)
            ->whereIn('status', MahasiswaLoanStatus::ACTIVE)
            ->withSum('returns', 'quantity')
            ->get();
        $returnSummary = [
            'outstanding' => $activeLoans->sum(fn (Loan $loan): int => $loan->outstandingQuantity()),
            'returned' => (int) LoanReturn::query()
                ->whereHas('loan', fn ($query) => $query->where('nim', $nim))
                ->sum('quantity'),
        ];

        // Peminjaman terdekat
        $nextLoan = (clone $loans)
            ->whereIn('status', [
                MahasiswaLoanStatus::DISETUJUI,
                MahasiswaLoanStatus::DIPINJAM,
            ])
            ->whereDate('tanggal_peminjaman', '>=', today())
            ->orderBy('tanggal_peminjaman')
            ->orderBy('jam_mulai')
            ->first();

        // Riwayat peminjaman terbaru
        $recentLoans = (clone $loans)
            ->latest()
            ->limit(5)
            ->get();

        // Inventaris yang tersedia
        $availableItems = Inventory::with(['category', 'location'])
            ->withAvailableStock()
            ->where('condition', 'Baik')
            ->where('quantity', '>', 0)
            ->latest()
            ->get()
            ->filter(fn (Inventory $item): bool => $item->availableQuantity() > 0)
            ->take(4)
            ->values();

        return view(
            'mahasiswa.dashboard',
            compact('stats', 'nextLoan', 'recentLoans', 'availableItems', 'returnSummary')
        );
    }
}
