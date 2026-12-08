<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJenisBantuanRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_bantuan' => $this->input('nama_bantuan') === '__lainnya__'
                ? trim((string) $this->input('nama_bantuan_lainnya'))
                : $this->input('nama_bantuan'),
            'sumber_bantuan' => $this->input('sumber_bantuan') === '__lainnya__'
                ? trim((string) $this->input('sumber_bantuan_lainnya'))
                : $this->input('sumber_bantuan'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_bantuan' => ['required', 'string', 'max:255', 'unique:jenis_bantuan,nama_bantuan'],
            'sumber_bantuan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_bantuan.unique' => 'Nama bantuan tersebut sudah terdaftar. Gunakan tombol Edit pada data yang ada atau pilih nama bantuan lain.',
        ];
    }
}
