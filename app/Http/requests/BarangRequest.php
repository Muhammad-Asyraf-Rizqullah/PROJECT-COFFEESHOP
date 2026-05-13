<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BarangRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama'          => 'required|string|max:100',
            'stok'          => 'required|integer|min:0',
            'satuan'        => 'nullable|string|max:20',
            'stok_minimum'  => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'  => 'Nama barang wajib diisi.',
            'stok.required'  => 'Stok wajib diisi.',
            'stok.integer'   => 'Stok harus berupa bilangan bulat.',
            'stok.min'       => 'Stok tidak boleh negatif.',
        ];
    }
}
