<?php

namespace App\Http\Requests;

use App\Models\Loan;
use App\Models\LoanReturn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi pencatatan pengembalian alat (BL-09, E.6, BR-05).
 */
class StoreReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Lapisan kedua setelah middleware role:admin di route (BR-11).
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        /** @var Loan $loan */
        $loan = $this->route('loan');
        $outstanding = $loan->outstandingQuantity();

        return [
            'quantity' => ['required', 'integer', 'min:1', "max:{$outstanding}"],
            'condition' => ['required', Rule::in(LoanReturn::CONDITIONS)],
            'returned_at' => [
                'required',
                'date',
                'before_or_equal:now',
                'after_or_equal:' . $loan->tanggal_peminjaman->format('Y-m-d'),
            ],
            // Catatan kerusakan wajib jika alat kembali dalam kondisi rusak.
            'notes' => [
                Rule::requiredIf(fn () => in_array($this->input('condition'), ['Rusak Ringan', 'Rusak Berat'], true)),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Jumlah unit yang dikembalikan wajib diisi.',
            'quantity.integer' => 'Jumlah unit harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah unit minimal 1.',
            'quantity.max' => 'Jumlah unit tidak boleh melebihi sisa pinjaman (:max unit).',
            'condition.required' => 'Kondisi alat wajib dipilih.',
            'condition.in' => 'Kondisi alat tidak valid.',
            'returned_at.required' => 'Tanggal dan waktu pengembalian wajib diisi.',
            'returned_at.date' => 'Format tanggal pengembalian tidak valid.',
            'returned_at.before_or_equal' => 'Waktu pengembalian tidak boleh di masa depan.',
            'returned_at.after_or_equal' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman.',
            'notes.required' => 'Catatan kerusakan wajib diisi jika alat kembali dalam kondisi rusak.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }

    /** Aturan bisnis: hanya peminjaman aktif yang bisa dicatat pengembaliannya. */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var Loan $loan */
                $loan = $this->route('loan');

                if (! $loan->isReturnable()) {
                    $validator->errors()->add(
                        'quantity',
                        'Peminjaman ini tidak sedang aktif atau sudah dikembalikan seluruhnya.'
                    );
                }
            },
        ];
    }
}
