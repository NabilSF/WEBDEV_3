<?php

namespace App\Models;

use App\Support\MahasiswaLoanStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
