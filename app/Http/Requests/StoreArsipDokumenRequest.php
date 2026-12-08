<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArsipDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $role = $this->user()?->role;

        return $role !== null
            && (! $role->permissions()->exists() || $role->hasPermission('domain.manage'));
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'nomor' => ['nullable', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:20480'],
        ];
    }
}
