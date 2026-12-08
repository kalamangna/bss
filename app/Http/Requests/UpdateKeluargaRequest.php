<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $keluarga = $this->route('keluarga');

        if (! $this->filled('nik_kepala_keluarga') && $keluarga?->nik_kepala_keluarga) {
            $this->merge(['nik_kepala_keluarga' => $keluarga->nik_kepala_keluarga]);
        }
    }

    public function rules(): array
    {
        $keluarga = $this->route('keluarga');

        return [
            'no_kk' => ['required', 'digits:16', Rule::unique('keluarga', 'no_kk')->ignore($keluarga)],
            'nik_kepala_keluarga' => ['nullable', 'digits:16', Rule::unique('penduduk', 'nik')->ignore(optional($keluarga->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->first())->id)],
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
            'wilayah_id' => ['required', 'integer', 'exists:wilayah,id'],
            'alamat_lengkap' => ['nullable', 'string'],
            'jumlah_anggota' => ['sometimes', 'integer', 'min:0'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
