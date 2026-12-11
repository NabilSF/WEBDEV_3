<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('locations', 'name')->ignore($this->route('location')),
            ],
            'room' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.max' => 'Nama lokasi maksimal 100 karakter.',
            'name.unique' => 'Nama lokasi sudah digunakan oleh lokasi lain.',
            'room.max' => 'Gedung / ruangan maksimal 120 karakter.',
            'description.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lokasi',
            'room' => 'gedung / ruangan',
            'description' => 'keterangan',
        ];
    }
}
