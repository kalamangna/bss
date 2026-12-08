<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keluarga_id' => ['required', 'integer', 'exists:keluarga,id'],
            'nik' => ['required', 'digits:16', 'unique:penduduk,nik'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'kewarganegaraan' => ['nullable', 'string', Rule::in(config('citizenship.options'))],
            'nama_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu' => ['nullable', 'string', 'max:255'],
            'hubungan_keluarga' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['nullable', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'agama' => ['nullable', 'string', 'max:255'],
            'status_perkawinan' => ['nullable', 'string', 'max:255'],
            'pendidikan_terakhir' => ['nullable', 'string', Rule::in(config('education.levels'))],
            'status_pendidikan' => ['nullable', 'string', 'max:255'],
            'pekerjaan_utama' => ['nullable', 'string', 'max:255'],
            'status_pekerjaan' => ['nullable', 'string', 'max:255'],
            'disabilitas' => ['sometimes', 'boolean'],
            'jenis_disabilitas' => ['nullable', 'required_if:disabilitas,1', 'string', Rule::in(config('disability.types'))],
            'memiliki_bpjs' => ['sometimes', 'boolean'],
            'tinggal_bersama' => ['sometimes', 'boolean'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
