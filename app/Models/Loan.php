<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'tanggal_peminjaman',
        'jam_mulai',
        'jam_selesai',
        'barang',
        'status',
    ];
}
