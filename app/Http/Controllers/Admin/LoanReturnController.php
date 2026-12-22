<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * BL-09 — Sebagai pengguna berwenang, saya mencatat jumlah dan kondisi pengembalian.
 */
class LoanReturnController extends Controller
{
    /** Daftar peminjaman yang alatnya masih di peminjam + riwayat pengembalian terbaru. */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $activeLoans = Loan::query()
            ->whereIn('status', MahasiswaLoanStatus::ACTIVE)
            ->whereNotNull('inventory_id')
            ->with('inventory')
            ->withSum('returns', 'quantity')
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($builder) use ($keyword): void {
                    $builder->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%")
                        ->orWhereHas('inventory', function ($inventoryQuery) use ($keyword): void {
                            $inventoryQuery->where('code', 'like', "%{$keyword}%")
                                ->orWhere('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('tanggal_peminjaman')
            ->paginate(10)
            ->withQueryString();

        $recentReturns = LoanReturn::query()
            ->with(['loan.inventory', 'recorder'])
            ->latest('returned_at')
            ->limit(8)
            ->get();

        $borrowedUnits = (int) Loan::whereIn('status', MahasiswaLoanStatus::ACTIVE)->sum('jumlah');
        $returnedUnits = (int) LoanReturn::whereHas(
            'loan',
            fn ($query) => $query->whereIn('status', MahasiswaLoanStatus::ACTIVE)
        )->sum('quantity');

        $summary = [
            'active_loans' => Loan::whereIn('status', MahasiswaLoanStatus::ACTIVE)->count(),
            'outstanding_units' => max(0, $borrowedUnits - $returnedUnits),
            'returns_today' => LoanReturn::whereDate('returned_at', today())->count(),
            'damaged_units' => (int) LoanReturn::where('condition', '!=', 'Baik')->sum('quantity'),
        ];

        return view('admin.returns.index', [
            'activeLoans' => $activeLoans,
            'recentReturns' => $recentReturns,
            'summary' => $summary,
            'keyword' => $keyword,
        ]);
    }

    public function store(StoreReturnRequest $request, Loan $loan): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($loan, $data, $request): void {
            // Kunci baris peminjaman agar dua admin tidak mencatat pengembalian
            // yang sama secara bersamaan (I.2: aman terhadap pemrosesan bersamaan).
            $lockedLoan = Loan::query()->whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedLoan->status, MahasiswaLoanStatus::ACTIVE, true)) {
                throw ValidationException::withMessages([
                    'quantity' => 'Peminjaman ini tidak sedang aktif.',
                ]);
            }

            // Hitung ulang sisa pinjaman setelah baris dikunci.
            $outstanding = $lockedLoan->outstandingQuantity();

            if ($data['quantity'] > $outstanding) {
                throw ValidationException::withMessages([
                    'quantity' => "Jumlah unit melebihi sisa pinjaman ({$outstanding} unit).",
                ]);
            }

            // 1. Simpan riwayat pengembalian.
            $lockedLoan->returns()->create([
                'quantity' => $data['quantity'],
                'condition' => $data['condition'],
                'notes' => $data['notes'] ?? null,
                'returned_at' => $data['returned_at'],
                'recorded_by' => $request->user()->id,
            ]);

            // 2. Unit rusak tidak kembali ke stok siap pinjam (BR-06, BR-07).
            if ($data['condition'] !== 'Baik' && $lockedLoan->inventory_id !== null) {
                Inventory::query()
                    ->whereKey($lockedLoan->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail()
                    ->increment('damaged_quantity', $data['quantity']);
            }

            // 3. Perbarui status: selesai jika semua unit sudah kembali (BR-05).
            $lockedLoan->update([
                'status' => $outstanding - $data['quantity'] === 0
                    ? MahasiswaLoanStatus::SELESAI
                    : MahasiswaLoanStatus::SEBAGIAN,
            ]);
        });

        $loan->refresh();

        $message = $loan->status === MahasiswaLoanStatus::SELESAI
            ? 'Pengembalian dicatat. Semua unit sudah kembali dan peminjaman selesai.'
            : "Pengembalian sebagian dicatat. Sisa {$loan->outstandingQuantity()} unit masih dipinjam.";

        return redirect()
            ->route('admin.loans.show', $loan)
            ->with('success', $message);
    }
}
