<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImportSpreadsheetRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'sumber' => ['required', 'string', 'max:255'],
            'nama_batch' => ['required', 'string', 'max:255'],
            'tanggal_import' => ['required', 'date'],
            'file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ];
    }
}