<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWilayahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_wilayah' => ['required', 'string', 'max:255', 'unique:wilayah,kode_wilayah'],
            'lingkungan' => ['required', 'string', 'max:255'],
            'rw' => ['required', 'string', 'max:255'],
            'rt' => ['required', 'string', 'max:255'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
