<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanReturn extends Model
{
    /** Kondisi alat setelah digunakan (E.6). */
    public const CONDITIONS = [
        'Baik',
        'Rusak Ringan',
        'Rusak Berat',
    ];

    protected $fillable = [
        'loan_id',
        'quantity',
        'condition',
        'notes',
        'returned_at',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'returned_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isDamaged(): bool
    {
        return $this->condition !== 'Baik';
    }
}
