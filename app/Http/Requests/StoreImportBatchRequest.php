<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImportBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sumber' => ['required', 'string', 'max:255'],
            'nama_batch' => ['required', 'string', 'max:255'],
            'tanggal_import' => ['required', 'date'],
            'total_rows' => ['sometimes', 'integer', 'min:0'],
            'berhasil' => ['sometimes', 'integer', 'min:0'],
            'gagal' => ['sometimes', 'integer', 'min:0'],
            'status' => ['required', 'string', 'max:255'],
            'imported_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
