<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'unique:bukus,isbn'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'min:1000', 'max:2100'],
            'jumlah_eksemplar' => ['required', 'integer', 'min:0'],
            'bahasa' => ['required', 'string', 'in:id,en,ar'],
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar.',
            'judul.required' => 'Judul wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'tahun.required' => 'Tahun terbit wajib diisi.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'bahasa.required' => 'Kolom bahasa wajib diisi.',
            'bahasa.string' => 'Kolom bahasa harus berupa teks.',
            'bahasa.in' => 'Kolom bahasa hanya boleh bernilai id, en, atau ar.',
        ];
    }
}