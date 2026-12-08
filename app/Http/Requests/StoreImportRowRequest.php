<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImportRowRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('raw_data'))) {
            $decoded = json_decode($this->input('raw_data'), true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['raw_data' => $decoded]);
            }
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'import_batch_id' => ['required', 'integer', 'exists:import_batches,id'],
            'row_number' => ['required', 'integer', 'min:1'],
            'raw_data' => ['required', 'array'],
            'status' => ['required', 'string', 'max:255'],
            'error_message' => ['nullable', 'string'],
            'processed_at' => ['nullable', 'date'],
        ];
    }
}
