<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWilayahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wilayah = $this->route('wilayah');

        return [
            'kode_wilayah' => [
                'required',
                'string',
                'max:255',
                Rule::unique('wilayah', 'kode_wilayah')->ignore($wilayah),
            ],
            'lingkungan' => ['required', 'string', 'max:255'],
            'rw' => ['required', 'string', 'max:255'],
            'rt' => ['required', 'string', 'max:255'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
