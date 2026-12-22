<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanApprovalService
{
    public function approve(Loan $loan, ?string $catatanAdmin = null): Loan
    {
        return DB::transaction(function () use ($loan, $catatanAdmin): Loan {
            $lockedLoan = Loan::query()
                ->whereKey($loan->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== MahasiswaLoanStatus::MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus menunggu persetujuan yang dapat disetujui.',
                ]);
            }

            if ($lockedLoan->inventory_id === null) {
                throw ValidationException::withMessages([
                    'inventory_id' => 'Pengajuan ini belum terhubung ke data inventaris sehingga tidak dapat disetujui.',
                ]);
            }

            $inventory = Inventory::query()
                ->whereKey($lockedLoan->inventory_id)
                ->lockForUpdate()
                ->first();

            if ($inventory === null) {
                throw ValidationException::withMessages([
                    'inventory_id' => 'Data inventaris terkait tidak ditemukan atau sudah dihapus.',
                ]);
            }

            if ($inventory->condition !== 'Baik') {
                throw ValidationException::withMessages([
                    'inventory_id' => "Alat {$inventory->name} sedang berstatus {$inventory->condition} sehingga tidak dapat disetujui.",
                ]);
            }

            // Stok siap pinjam = aset fisik - unit rusak - unit yang masih dipinjam
            // (termasuk peminjaman "Sebagian Dikembalikan"). Rumus ada di model Inventory
            // agar sama persis dengan yang ditampilkan di halaman admin (BR-01, BR-06, BR-07).
            $available = $inventory->availableQuantity();
            $requested = max(1, (int) $lockedLoan->jumlah);

            if ($requested > $available) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tersedia tidak mencukupi untuk {$inventory->name}. Diminta: {$requested} unit, tersedia: {$available} unit (aset fisik: {$inventory->quantity}, rusak: {$inventory->damagedQuantity()}, masih dipinjam: {$inventory->reservedQuantity()}).",
                ]);
            }

            $note = $catatanAdmin !== null ? trim($catatanAdmin) : null;

            $lockedLoan->update([
                'status' => MahasiswaLoanStatus::DISETUJUI,
                'catatan_admin' => $note !== '' ? $note : null,
                'approved_at' => now(),
                'rejected_at' => null,
            ]);

            return $lockedLoan->refresh();
        });
    }

    public function reject(Loan $loan, string $catatanAdmin): Loan
    {
        return DB::transaction(function () use ($loan, $catatanAdmin): Loan {
            $lockedLoan = Loan::query()
                ->whereKey($loan->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLoan->status !== MahasiswaLoanStatus::MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus menunggu persetujuan yang dapat ditolak.',
                ]);
            }

            $lockedLoan->update([
                'status' => MahasiswaLoanStatus::DITOLAK,
                'catatan_admin' => trim($catatanAdmin),
                'rejected_at' => now(),
                'approved_at' => null,
            ]);

            return $lockedLoan->refresh();
        });
    }
}
