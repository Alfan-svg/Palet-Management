<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OutgoingTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'customer_id'      => ['required', 'integer', Rule::exists('customers', 'id')->whereNull('deleted_at')->where('status', 'active')],
            'pallet_type_id'   => ['required', 'integer', Rule::exists('pallet_types', 'id')->whereNull('deleted_at')->where('status', 'active')],
            'quantity'         => ['required', 'integer', 'min:1', 'max:99999'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_date.required'      => 'Tanggal transaksi wajib diisi.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh lebih dari hari ini.',
            'customer_id.required'           => 'Customer wajib dipilih.',
            'customer_id.exists'             => 'Customer tidak valid atau tidak aktif.',
            'pallet_type_id.required'        => 'Jenis palet wajib dipilih.',
            'pallet_type_id.exists'          => 'Jenis palet tidak valid atau tidak aktif.',
            'quantity.required'              => 'Jumlah palet wajib diisi.',
            'quantity.min'                   => 'Jumlah palet minimal 1.',
            'quantity.integer'               => 'Jumlah palet harus berupa angka.',
        ];
    }
}
