<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Loan;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanRequestController extends Controller
{
    public function create(Request $request): View
    {
        $availableItems = Inventory::withAvailableStock()
            ->where('condition', 'Baik')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->filter(fn (Inventory $item): bool => $item->availableQuantity() > 0)
            ->values();

        return view('mahasiswa.loans.create', [
            'selectedInventoryId' => $request->query('inventory_id'),
            'availableItems' => $availableItems,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_id' => ['required', 'integer', 'exists:inventories,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_peminjaman' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
        ], [
            'inventory_id.required' => 'Alat laboratorium wajib dipilih.',
            'inventory_id.exists' => 'Alat yang dipilih tidak ditemukan di inventaris.',
            'jumlah.required' => 'Jumlah unit wajib diisi.',
            'jumlah.integer' => 'Jumlah unit harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah unit minimal 1.',
            'tanggal_peminjaman.required' => 'Tanggal peminjaman wajib diisi.',
            'tanggal_peminjaman.date' => 'Format tanggal peminjaman tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $inventory = Inventory::withAvailableStock()
            ->findOrFail($validated['inventory_id']);

        if ($inventory->condition !== 'Baik') {
            throw ValidationException::withMessages([
                'inventory_id' => "Alat {$inventory->name} sedang berstatus {$inventory->condition} sehingga belum dapat dipinjam.",
            ]);
        }

        $requestedQty = (int) $validated['jumlah'];
        $availableQty = $inventory->availableQuantity();

        if ($requestedQty > $availableQty) {
            throw ValidationException::withMessages([
                'jumlah' => "Jumlah melebihi stok tersedia untuk {$inventory->name}. Maksimal yang dapat diajukan: {$availableQty} unit.",
            ]);
        }

        // Mengambil identitas dari akun mahasiswa yang sedang login
        $student = $request->user();

        Loan::create([
            'nama' => $student->name,
            'nim' => $student->nim,
            'inventory_id' => $inventory->id,
            'barang' => $inventory->name,
            'jumlah' => $requestedQty,
            'tanggal_peminjaman' => $validated['tanggal_peminjaman'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'status' => MahasiswaLoanStatus::MENUNGGU,
        ]);

        return redirect()
            ->route('mahasiswa.history')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim! Status awal: menunggu persetujuan.');
    }
}
