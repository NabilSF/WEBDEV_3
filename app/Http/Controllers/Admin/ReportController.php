<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * BL-10 — Sebagai pengguna berwenang, saya memfilter riwayat transaksi.
 */
class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        $filters = $request->filters();
        $tab = $filters['tab'] ?? 'peminjaman';

        $data = [
            'tab' => $tab,
            'filters' => $filters,
            'statuses' => MahasiswaLoanStatus::LABELS,
            'inventoryOptions' => Inventory::orderBy('name')->get(['id', 'code', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'conditions' => Inventory::CONDITIONS,
        ];

        if ($tab === 'inventaris') {
            return view('admin.reports.index', $data + $this->inventoryReport($filters));
        }

        return view('admin.reports.index', $data + $this->loanReport($filters));
    }

    /** Ekspor laporan peminjaman (sesuai filter aktif) ke CSV — fitur pengayaan. */
    public function export(ReportFilterRequest $request): StreamedResponse
    {
        $filters = $request->filters();
        $fileName = 'laporan-peminjaman-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($filters): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar huruf terbaca benar di Excel

            fputcsv($out, [
                'No Transaksi', 'Nama', 'NIM', 'Alat', 'Kode Alat', 'Jumlah',
                'Tanggal Pinjam', 'Jam Pinjam', 'Rencana Kembali', 'Status',
                'Sudah Kembali', 'Sisa', 'Kembali Aktual Terakhir', 'Kondisi Setelah Kembali', 'Catatan Admin',
            ], ';');

            $this->filteredLoans($filters)
                ->with(['inventory', 'returns'])
                ->orderByDesc('tanggal_peminjaman')
                ->orderByDesc('id')
                ->chunk(200, function ($loans) use ($out): void {
                    foreach ($loans as $loan) {
                        fputcsv($out, [
                            $loan->transactionCode(),
                            $loan->nama,
                            $loan->nim,
                            $loan->inventory?->name ?? $loan->barang,
                            $loan->inventory?->code ?? '-',
                            $loan->jumlah ?? 1,
                            MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman),
                            MahasiswaLoanStatus::formatTime($loan->jam_mulai),
                            MahasiswaLoanStatus::formatDate($loan->tanggal_peminjaman) . ' ' . MahasiswaLoanStatus::formatTime($loan->jam_selesai),
                            MahasiswaLoanStatus::label($loan->status),
                            $loan->returnedQuantity(),
                            $loan->outstandingQuantity(),
                            $loan->lastReturnedAt()?->format('d/m/Y H:i') ?? '-',
                            $loan->returnConditionSummary(),
                            $loan->catatan_admin ?? '',
                        ], ';');
                    }
                });

            fclose($out);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Query dasar peminjaman sesuai filter (tanpa urutan, agar bisa dipakai untuk agregat). */
    private function filteredLoans(array $filters): Builder
    {
        return Loan::query()
            ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('tanggal_peminjaman', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('tanggal_peminjaman', '<=', $date))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['inventory_id'] ?? null, fn ($q, $id) => $q->where('inventory_id', $id))
            ->when($filters['q'] ?? null, function ($q, $keyword): void {
                $q->where(function ($builder) use ($keyword): void {
                    $builder->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%");
                });
            });
    }

    private function loanReport(array $filters): array
    {
        $base = $this->filteredLoans($filters);

        $loans = (clone $base)
            ->with(['inventory', 'returns'])
            ->orderByDesc('tanggal_peminjaman')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statusCounts = (clone $base)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'transactions' => (clone $base)->count(),
            'borrowed_units' => (int) (clone $base)->sum('jumlah'),
            'returned_units' => (int) LoanReturn::whereIn('loan_id', (clone $base)->select('id'))->sum('quantity'),
            'damaged_units' => (int) LoanReturn::whereIn('loan_id', (clone $base)->select('id'))
                ->where('condition', '!=', 'Baik')
                ->sum('quantity'),
        ];

        return compact('loans', 'statusCounts', 'summary');
    }

    private function inventoryReport(array $filters): array
    {
        $base = Inventory::query()
            ->search($filters['q'] ?? null)
            ->filterCategory($filters['category_id'] ?? null)
            ->filterCondition($filters['condition'] ?? null);

        $inventories = (clone $base)
            ->with(['category', 'location'])
            ->withAvailableStock()
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // Total keseluruhan dihitung dari semua alat yang cocok, bukan hanya halaman ini.
        $all = (clone $base)->withAvailableStock()->get();

        $summary = [
            'items' => $all->count(),
            'units' => (int) $all->sum('quantity'),
            'damaged' => (int) $all->sum(fn (Inventory $item) => $item->damagedQuantity()),
            'borrowed' => (int) $all->sum(fn (Inventory $item) => $item->reservedQuantity()),
            'available' => (int) $all->sum(fn (Inventory $item) => $item->availableQuantity()),
        ];

        return compact('inventories', 'summary');
    }
}
