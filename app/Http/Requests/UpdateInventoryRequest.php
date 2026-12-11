<?php

namespace App\Http\Requests;

use App\Models\Inventory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('inventories', 'code')->ignore($this->route('inventory')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'string', Rule::in(Inventory::CONDITIONS)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode alat wajib diisi.',
            'code.max' => 'Kode alat maksimal 50 karakter.',
            'code.unique' => 'Kode alat sudah digunakan oleh inventaris lain.',
            'name.required' => 'Nama alat wajib diisi.',
            'name.max' => 'Nama alat maksimal 150 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'location_id.required' => 'Lokasi penyimpanan wajib dipilih.',
            'location_id.exists' => 'Lokasi penyimpanan yang dipilih tidak valid.',
            'quantity.required' => 'Jumlah unit wajib diisi.',
            'quantity.integer' => 'Jumlah unit harus berupa angka bulat.',
            'quantity.min' => 'Jumlah unit minimal 1.',
            'condition.required' => 'Kondisi alat wajib dipilih.',
            'condition.in' => 'Kondisi alat harus salah satu dari: '.implode(', ', Inventory::CONDITIONS).'.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode alat',
            'name' => 'nama alat',
            'category_id' => 'kategori',
            'location_id' => 'lokasi penyimpanan',
            'quantity' => 'jumlah unit',
            'condition' => 'kondisi alat',
            'description' => 'deskripsi',
        ];
    }
}
