<?php

namespace App\Http\Requests;

use App\Models\Keluarga;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKeluargaDesilDtsnRequest extends FormRequest
{
    private const SUMBER_DATA = 'siks.kemensos.go.id';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['sumber_data' => self::SUMBER_DATA]);
    }

    public function rules(): array
    {
        $keluarga = $this->route('keluarga');
        $existing = $keluarga instanceof Keluarga ? $keluarga->desilDtsn()
            ->where('tahun', $this->input('tahun'))
            ->where('triwulan', $this->input('triwulan'))
            ->first() : null;

        return [
            'master_desil_dtsn_id' => ['required', 'integer', 'exists:master_desil_dtsn,id'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'triwulan' => [
                'required',
                'integer',
                Rule::in([1, 2, 3, 4]),
                Rule::unique('keluarga_desil_dtsn')->where(fn ($query) => $query
                    ->where('keluarga_id', $keluarga->id))->ignore($existing?->id),
            ],
            'sumber_data' => ['required', 'string', 'max:255', Rule::in([self::SUMBER_DATA])],
            'tanggal_ditetapkan' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}