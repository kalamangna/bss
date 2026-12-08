<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGoogleSheetRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama_batch' => ['required', 'string', 'max:255'],
            'tanggal_import' => ['required', 'date'],
            'url' => ['required', 'url', 'max:2048'],
        ];
    }
}