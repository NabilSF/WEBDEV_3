<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function create()
    {
        return view('loans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:30',
            'tanggal_peminjaman' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'barang' => 'required|string|max:255',
        ]);

        Loan::create($validated);

        return redirect()
            ->route('loans.create')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }
}
