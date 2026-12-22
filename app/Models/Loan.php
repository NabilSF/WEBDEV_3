<?php

namespace App\Models;

use App\Support\MahasiswaLoanStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'tanggal_peminjaman',
        'jam_mulai',
        'jam_selesai',
        'barang',
        'inventory_id',
        'jumlah',
        'status',
        'catatan_admin',
        'approved_at',
        'rejected_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_peminjaman' => 'date',
            'jumlah' => 'integer',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function isPending(): bool
    {
        return $this->status === MahasiswaLoanStatus::MENUNGGU;
    }

    /** Riwayat pengembalian peminjaman ini (BL-09). */
    public function returns(): HasMany
    {
        return $this->hasMany(LoanReturn::class);
    }

    /** Total unit yang sudah dikembalikan. */
    public function returnedQuantity(): int
    {
        if (array_key_exists('returns_sum_quantity', $this->attributes)) {
            return (int) ($this->attributes['returns_sum_quantity'] ?? 0);
        }

        if ($this->relationLoaded('returns')) {
            return (int) $this->returns->sum('quantity');
        }

        return (int) $this->returns()->sum('quantity');
    }

    /** Sisa unit yang masih dipinjam (belum dikembalikan). */
    public function outstandingQuantity(): int
    {
        return max(0, (int) ($this->jumlah ?? 1) - $this->returnedQuantity());
    }

    /** Nomor transaksi yang ditampilkan di laporan, mis. PJM-00012. */
    public function transactionCode(): string
    {
        return 'PJM-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    /** Waktu pengembalian aktual terakhir (null jika belum ada pengembalian). */
    public function lastReturnedAt(): ?\DateTimeInterface
    {
        $returns = $this->relationLoaded('returns') ? $this->returns : $this->returns()->get();

        return $returns->max('returned_at');
    }

    /** Ringkasan kondisi setelah kembali, mis. "2 Baik, 1 Rusak Ringan". */
    public function returnConditionSummary(): string
    {
        $returns = $this->relationLoaded('returns') ? $this->returns : $this->returns()->get();

        if ($returns->isEmpty()) {
            return '-';
        }

        return $returns->groupBy('condition')
            ->map(fn ($items, $condition) => $items->sum('quantity') . ' ' . $condition)
            ->implode(', ');
    }

    /** Pengembalian hanya bisa dicatat untuk peminjaman aktif yang masih punya sisa. */
    public function isReturnable(): bool
    {
        return in_array($this->status, MahasiswaLoanStatus::ACTIVE, true)
            && $this->inventory_id !== null
            && $this->outstandingQuantity() > 0;
    }
}
