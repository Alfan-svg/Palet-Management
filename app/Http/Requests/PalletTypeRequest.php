<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PalletTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $palletTypeId = $this->route('pallet_type')?->id;

        return [
            'code'        => ['required', 'string', 'max:20', Rule::unique('pallet_types', 'code')->ignore($palletTypeId)->whereNull('deleted_at')],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'status'      => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'   => 'Kode jenis palet wajib diisi.',
            'code.unique'     => 'Kode jenis palet sudah digunakan.',
            'code.max'        => 'Kode maksimal 20 karakter.',
            'name.required'   => 'Nama jenis palet wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}
