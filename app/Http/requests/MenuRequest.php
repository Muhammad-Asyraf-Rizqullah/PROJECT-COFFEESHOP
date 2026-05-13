<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama'         => 'required|string|max:100',
            'kategori'     => 'nullable|string|max:50',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // maks 2MB
            'deskripsi'    => 'nullable|string|max:500',
            'is_available' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'   => 'Nama menu wajib diisi.',
            'harga.required'  => 'Harga wajib diisi.',
            'harga.numeric'   => 'Harga harus berupa angka.',
            'stok.required'   => 'Stok wajib diisi.',
            'stok.integer'    => 'Stok harus berupa bilangan bulat.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.max'      => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    // Normalisasi is_available (checkbox)
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_available' => $this->has('is_available') ? 1 : 0,
        ]);
    }
}
