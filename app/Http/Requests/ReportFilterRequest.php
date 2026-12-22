<?php

namespace App\Http\Requests;

use App\Models\Inventory;
use App\Support\MahasiswaLoanStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi filter laporan (BL-10, E.7, UAS-10).
 */
class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'tab' => ['nullable', Rule::in(['peminjaman', 'inventaris'])],

            // Filter laporan peminjaman
            'date_from' => ['nullable', 'date'],
            'date_to' => array_values(array_filter([
                'nullable',
                'date',
                $this->filled('date_from') ? 'after_or_equal:date_from' : null,
            ])),
            'q' => ['nullable', 'string', 'max:100'],
            'inventory_id' => ['nullable', 'integer', 'exists:inventories,id'],
            'status' => ['nullable', Rule::in(array_keys(MahasiswaLoanStatus::LABELS))],

            // Filter laporan inventaris
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'condition' => ['nullable', Rule::in(Inventory::CONDITIONS)],
        ];
    }

    public function messages(): array
    {
        return [
            'date_from.date' => 'Tanggal awal tidak valid.',
            'date_to.date' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'q.max' => 'Kata kunci maksimal 100 karakter.',
            'inventory_id.exists' => 'Alat yang dipilih tidak ditemukan.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'condition.in' => 'Kondisi yang dipilih tidak valid.',
        ];
    }

    /** Filter yang sudah tervalidasi, tanpa nilai kosong. */
    public function filters(): array
    {
        return array_filter(
            $this->validated(),
            fn ($value) => $value !== null && $value !== ''
        );
    }
}
