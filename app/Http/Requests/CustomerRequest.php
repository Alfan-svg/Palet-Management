<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')?->id;

        return [
            'code'    => ['required', 'string', 'max:20', Rule::unique('customers', 'code')->ignore($customerId)->whereNull('deleted_at')],
            'name'    => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'status'  => ['required', Rule::in(['active', 'inactive'])],
            'notes'   => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'   => 'Kode customer wajib diisi.',
            'code.unique'     => 'Kode customer sudah digunakan.',
            'code.max'        => 'Kode customer maksimal 20 karakter.',
            'name.required'   => 'Nama customer wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
        ];
    }
}
