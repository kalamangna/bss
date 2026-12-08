<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRumahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_kepemilikan' => ['nullable', 'string', 'max:255'],
            'kondisi_umum' => ['nullable', 'string', 'max:255'],
            'jenis_lantai' => ['nullable', 'string', 'max:255'],
            'jenis_dinding' => ['nullable', 'string', 'max:255'],
            'jenis_atap' => ['nullable', 'string', 'max:255'],
            'sumber_air' => ['nullable', 'string', 'max:255'],
            'sumber_penerangan' => ['nullable', 'string', 'max:255'],
            'daya_listrik' => ['nullable', 'string', 'max:255'],
            'foto_tampak_depan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_tampak_samping' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_tampak_dalam' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'memiliki_toilet' => ['sometimes', 'boolean'],
            'memiliki_septic_tank' => ['sometimes', 'boolean'],
            'rawan_banjir' => ['sometimes', 'boolean'],
            'membutuhkan_perbaikan' => ['sometimes', 'boolean'],
            'bagian_perbaikan' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lokasi_maps' => ['nullable', 'string', 'max:255'],
            'keluarga_ids' => ['required', 'array', 'min:1'],
            'keluarga_ids.*' => ['integer', 'exists:keluarga,id'],
        ];
    }
}
