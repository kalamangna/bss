<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keluarga_id' => ['required', 'integer', 'exists:keluarga,id'],
            'penduduk_id' => ['nullable', 'integer', 'exists:penduduk,id'],
            'jenis_dokumen' => ['required', 'string', 'max:255'],
            'nama_file' => ['required', 'string', 'max:255'],
            'path_file' => ['required', 'string', 'max:255'],
            'url_file' => ['nullable', 'url', 'max:255'],
            'mime_type' => ['nullable', 'string', 'max:255'],
            'ukuran_file' => ['nullable', 'integer', 'min:0'],
            'uploaded_by' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}
