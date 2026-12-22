<?php

namespace App\Http\Controllers;

use App\Http\Requests\RejectLoanRequest;
use App\Models\Loan;
use App\Services\LoanApprovalService;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLoanController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $loans = Loan::query()
            ->with(['inventory' => fn ($query) => $query->withAvailableStock()])
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($builder) use ($keyword): void {
                    $builder->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%")
                        ->orWhere('barang', 'like', "%{$keyword}%")
                        ->orWhereHas('inventory', function ($inventoryQuery) use ($keyword): void {
                            $inventoryQuery->where('code', 'like', "%{$keyword}%")
                                ->orWhere('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when(
                is_string($status) && array_key_exists($status, MahasiswaLoanStatus::LABELS),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'total' => Loan::count(),
            'menunggu' => Loan::where('status', MahasiswaLoanStatus::MENUNGGU)->count(),
            'disetujui' => Loan::where('status', MahasiswaLoanStatus::DISETUJUI)->count(),
            'ditolak' => Loan::where('status', MahasiswaLoanStatus::DITOLAK)->count(),
        ];

        return view('admin.loans.index', [
            'loans' => $loans,
            'counts' => $counts,
            'statuses' => MahasiswaLoanStatus::LABELS,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'inventory' => fn ($query) => $query->with(['category', 'location'])->withAvailableStock(),
            'returns' => fn ($query) => $query->with('recorder')->latest('returned_at'),
        ]);

        return view('admin.loans.show', [
            'loan' => $loan,
        ]);
    }

    public function approve(Request $request, Loan $loan, LoanApprovalService $service): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $service->approve($loan, $validated['catatan_admin'] ?? null);

        return redirect()
            ->route('admin.loans.show', $loan)
            ->with('success', 'Pengajuan peminjaman berhasil disetujui. Stok tersedia inventaris telah diperbarui.');
    }

    public function reject(RejectLoanRequest $request, Loan $loan, LoanApprovalService $service): RedirectResponse
    {
        $service->reject($loan, $request->validated('catatan_admin'));

        return redirect()
            ->route('admin.loans.show', $loan)
            ->with('success', 'Pengajuan peminjaman telah ditolak dan alasan telah dicatat.');
    }
}
