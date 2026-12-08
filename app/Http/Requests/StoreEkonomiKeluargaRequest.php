<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEkonomiKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keluarga_id' => ['required', 'integer', 'exists:keluarga,id'],
            'penghasilan_keluarga' => ['nullable', 'numeric', 'min:0'],
            'penghasilan_tetap' => ['sometimes', 'boolean'],
            'anggota_produktif_tidak_bekerja' => ['sometimes', 'boolean'],
            'memiliki_usaha' => ['sometimes', 'boolean'],
            'jenis_usaha' => ['nullable', 'string', 'max:255'],
            'usaha_di_bongki' => ['sometimes', 'boolean'],
            'memiliki_aset' => ['sometimes', 'boolean'],
            'aset_produktif' => ['nullable', 'string'],
        ];
    }
}
