<?php

namespace App\Http\Requests;

use App\Models\Penduduk;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreKesehatanPendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'penduduk_id' => ['required', 'integer', 'exists:penduduk,id'],
            'status_kesehatan' => ['nullable', Rule::in(array_keys(config('health.status_kesehatan')))],
            'kategori_khusus' => ['nullable', Rule::in(array_keys(config('health.kategori_khusus')))],
            'indikasi_stunting' => ['nullable', 'boolean'],
            'status_kehamilan' => ['nullable', Rule::in(array_keys(config('health.status_kehamilan')))],
            'usia_kehamilan' => ['nullable', Rule::in(config('health.usia_kehamilan'))],
            'pemeriksaan_kehamilan' => ['nullable', Rule::in(array_keys(config('health.pemeriksaan_kehamilan')))],
            'tempat_pemeriksaan' => ['nullable', Rule::in(array_keys(config('health.tempat_pemeriksaan')))],
            'kebutuhan_pendampingan' => ['nullable', Rule::in(array_keys(config('health.kebutuhan_pendampingan')))],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $category = $this->input('kategori_khusus');
            $resident = Penduduk::query()->find($this->input('penduduk_id'));
            $hasStunting = $this->filled('indikasi_stunting');
            $hasPregnancyData = collect([
                'status_kehamilan',
                'usia_kehamilan',
                'pemeriksaan_kehamilan',
                'tempat_pemeriksaan',
            ])->contains(fn (string $field) => $this->filled($field));

            if ($category === 'BAYI_BALITA' && ! $hasStunting) {
                $validator->errors()->add('indikasi_stunting', 'Pilih status indikasi stunting untuk kategori bayi/balita.');
            }

            if ($category !== 'IBU_HAMIL' && $hasPregnancyData) {
                $validator->errors()->add('kategori_khusus', 'Isian kehamilan hanya berlaku untuk kategori ibu hamil.');
            }

            if ($category === 'IBU_HAMIL' && $this->input('status_kehamilan') !== 'HAMIL') {
                $validator->errors()->add('status_kehamilan', 'Kategori ibu hamil harus memiliki status kehamilan Hamil.');
            }

            if ($resident && $category && ! $this->categoryMatchesResident($category, $resident)) {
                $validator->errors()->add('kategori_khusus', 'Kategori khusus tidak sesuai dengan umur atau jenis kelamin penduduk.');
            }
        }];
    }

    private function categoryMatchesResident(string $category, Penduduk $resident): bool
    {
        $age = $resident->tanggal_lahir?->age;
        $gender = strtolower(trim((string) $resident->jenis_kelamin));

        return match ($category) {
            'BAYI_BALITA' => $age === null || $age <= 5,
            'LANSIA' => $age === null || $age >= 60,
            'IBU_HAMIL' => ($age === null || ($age > 5 && $age < 60)) && in_array($gender, ['perempuan', 'wanita'], true),
            default => true,
        };
    }
}
