<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        // Mengambil NIM dari akun mahasiswa yang sedang login
        $nim = (string) $request->user()->nim;

        $status = $request->query('status');

        // Mengambil riwayat peminjaman berdasarkan NIM
        $loans = Loan::with('inventory')
            ->where('nim', $nim)
            ->when(
                is_string($status) && array_key_exists($status, MahasiswaLoanStatus::LABELS),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.history', [
            'loans' => $loans,
            'statuses' => MahasiswaLoanStatus::LABELS,
        ]);
    }
}
