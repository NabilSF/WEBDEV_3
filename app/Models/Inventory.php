<?php

namespace App\Models;

use App\Support\MahasiswaLoanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Inventory extends Model
{
    public const CONDITIONS = [
        'Baik',
        'Rusak Ringan',
        'Rusak Berat',
        'Dalam Perbaikan',
    ];

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'location_id',
        'quantity',
        'condition',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'damaged_quantity' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', MahasiswaLoanStatus::ACTIVE);
    }

    /** Pengembalian (sebagian) dari peminjaman yang masih aktif. */
    public function activeLoanReturns(): HasManyThrough
    {
        return $this->hasManyThrough(LoanReturn::class, Loan::class)
            ->whereIn('loans.status', MahasiswaLoanStatus::ACTIVE);
    }

    public function scopeWithAvailableStock(Builder $query): Builder
    {
        return $query->withSum('activeLoans', 'jumlah')
            ->withSum('activeLoanReturns', 'quantity');
    }

    /** Unit yang masih dipegang peminjam = jumlah dipinjam - yang sudah kembali. */
    public function reservedQuantity(): int
    {
        $borrowed = array_key_exists('active_loans_sum_jumlah', $this->attributes)
            ? (int) ($this->attributes['active_loans_sum_jumlah'] ?? 0)
            : (int) $this->activeLoans()->sum('jumlah');

        $returned = array_key_exists('active_loan_returns_sum_quantity', $this->attributes)
            ? (int) ($this->attributes['active_loan_returns_sum_quantity'] ?? 0)
            : (int) $this->activeLoanReturns()->sum('loan_returns.quantity');

        return max(0, $borrowed - $returned);
    }

    /** Unit rusak/dalam perbaikan, tidak dihitung sebagai stok siap pinjam (BR-06). */
    public function damagedQuantity(): int
    {
        return (int) ($this->damaged_quantity ?? 0);
    }

    public function availableQuantity(): int
    {
        return max(0, (int) $this->quantity - $this->damagedQuantity() - $this->reservedQuantity());
    }

    public function isBorrowable(): bool
    {
        return $this->condition === 'Baik' && $this->availableQuantity() > 0;
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($keyword): void {
            $builder->where('code', 'like', "%{$keyword}%")
                ->orWhere('name', 'like', "%{$keyword}%")
                ->orWhereHas('category', function (Builder $categoryQuery) use ($keyword): void {
                    $categoryQuery->where('name', 'like', "%{$keyword}%");
                });
        });
    }

    public function scopeFilterCategory(Builder $query, mixed $categoryId): Builder
    {
        if ($categoryId === null || $categoryId === '') {
            return $query;
        }

        return $query->where('category_id', (int) $categoryId);
    }

    public function scopeFilterCondition(Builder $query, ?string $condition): Builder
    {
        if ($condition === null || $condition === '') {
            return $query;
        }

        return $query->where('condition', $condition);
    }
}
