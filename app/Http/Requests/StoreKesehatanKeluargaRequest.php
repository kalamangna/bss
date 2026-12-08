<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKesehatanKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $familyId = $this->input('keluarga_id');
        $memberRule = Rule::exists('penduduk', 'id')->where(fn ($query) => $query->where('keluarga_id', $familyId));

        return [
            'keluarga_id' => ['required', 'integer', 'exists:keluarga,id'],
            'ada_bayi_balita' => ['sometimes', 'boolean'],
            'terdata_posyandu' => ['sometimes', 'boolean'],
            'rutin_posyandu' => ['sometimes', 'boolean'],
            'ada_ibu_hamil' => ['sometimes', 'boolean'],
            'butuh_pendampingan' => ['sometimes', 'boolean'],
            'ada_lansia' => ['sometimes', 'boolean'],
            'kondisi_lansia' => ['nullable', 'string'],
            'bayi_balita_penduduk_ids' => ['nullable', 'array', 'required_if:ada_bayi_balita,1', 'min:1'],
            'bayi_balita_penduduk_ids.*' => ['integer', $memberRule],
            'lansia_penduduk_ids' => ['nullable', 'array', 'required_if:ada_lansia,1', 'min:1'],
            'lansia_penduduk_ids.*' => ['integer', $memberRule],
            'ibu_hamil_followups' => ['nullable', 'array', 'required_if:ada_ibu_hamil,1', 'min:1'],
            'ibu_hamil_followups.*.penduduk_id' => ['required', 'integer', $memberRule],
            'ibu_hamil_followups.*.usia_kehamilan' => ['nullable', 'integer', 'between:0,45'],
            'ibu_hamil_followups.*.pemeriksaan_kehamilan' => ['nullable', 'string', 'max:255'],
            'ibu_hamil_followups.*.tempat_pemeriksaan' => ['nullable', 'string', 'max:255'],
        ];
    }
}
