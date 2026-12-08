<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenerimaBantuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keluarga_id' => ['required', 'integer', 'exists:keluarga,id'],
            'bantuan_ids' => ['required', 'array', 'min:1'],
            'bantuan_ids.*' => [
                'integer',
                'distinct',
                'exists:jenis_bantuan,id',
                Rule::unique('penerima_bantuan', 'jenis_bantuan_id')->where(fn ($query) => $query
                    ->where('keluarga_id', $this->input('keluarga_id'))
                    ->where('status', 'AKTIF')),
            ],
            'jenis_bantuan_id' => ['nullable', 'integer', 'exists:jenis_bantuan,id'],
            'status' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
