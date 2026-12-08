<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_kk' => ['required', 'digits:16', 'unique:keluarga,no_kk'],
            'nik_kepala_keluarga' => ['required', 'digits:16', 'unique:penduduk,nik'],
            'nama_kepala_keluarga' => ['required', 'string', 'max:255'],
            'kewarganegaraan_kepala' => ['nullable', 'string', Rule::in(config('citizenship.options'))],
            'nama_ayah_kepala' => ['nullable', 'string', 'max:255'],
            'nama_ibu_kepala' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir_kepala' => ['nullable', 'date'],
            'jenis_kelamin_kepala' => ['nullable', 'string', 'max:255'],
            'agama_kepala' => ['nullable', 'string', 'max:255'],
            'status_perkawinan_kepala' => ['nullable', 'string', 'max:255'],
            'pekerjaan_kepala' => ['nullable', 'string', 'max:255'],
            'status_pekerjaan_kepala' => ['nullable', 'string', 'max:255'],
            'tempat_lahir_kepala' => ['nullable', 'string', 'max:255'],
            'pendidikan_terakhir_kepala' => ['nullable', 'string', Rule::in(config('education.levels'))],
            'status_pendidikan_kepala' => ['nullable', 'string', 'max:255'],
            'disabilitas_kepala' => ['sometimes', 'boolean'],
            'jenis_disabilitas_kepala' => ['nullable', 'required_if:disabilitas_kepala,1', 'string', Rule::in(config('disability.types'))],
            'memiliki_bpjs_kepala' => ['sometimes', 'boolean'],
            'tinggal_bersama_kepala' => ['sometimes', 'boolean'],
            'penghasilan_kepala' => ['nullable', 'numeric', 'min:0'],
            'alamat_lengkap' => ['nullable', 'string'],
            'wilayah_id' => ['required', 'integer', 'exists:wilayah,id'],
            'jumlah_anggota' => ['sometimes', 'integer', 'min:0'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
