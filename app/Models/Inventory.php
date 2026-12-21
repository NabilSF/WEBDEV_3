<?php

namespace App\Models;

use App\Support\MahasiswaLoanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->hasMany(Loan::class)->whereIn('status', [
            MahasiswaLoanStatus::DISETUJUI,
            MahasiswaLoanStatus::DIPINJAM,
        ]);
    }

    public function scopeWithAvailableStock(Builder $query): Builder
    {
        return $query->withSum('activeLoans', 'jumlah');
    }

    public function reservedQuantity(): int
    {
        if (array_key_exists('active_loans_sum_jumlah', $this->attributes)) {
            return (int) ($this->attributes['active_loans_sum_jumlah'] ?? 0);
        }

        return (int) $this->activeLoans()->sum('jumlah');
    }

    public function availableQuantity(): int
    {
        return max(0, (int) $this->quantity - $this->reservedQuantity());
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
