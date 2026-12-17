<?php

namespace App\Http\Requests;

use App\Models\OutgoingTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReturnTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'outgoing_transaction_id' => [
                'required',
                'integer',
                Rule::exists('outgoing_transactions', 'id')->whereNull('deleted_at'),
            ],
            'return_date' => ['required', 'date', 'before_or_equal:today'],
            'quantity'    => ['required', 'integer', 'min:1', 'max:99999'],
            'condition'   => ['required', Rule::in(['good', 'damaged', 'lost'])],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Validasi bisnis tambahan setelah rule dasar.
     * BR-005: Jumlah pengembalian tidak boleh melebihi saldo outstanding.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $outgoingId = $this->input('outgoing_transaction_id');
            $quantity   = (int) $this->input('quantity', 0);

            if (! $outgoingId) {
                return;
            }

            $outgoing = OutgoingTransaction::find($outgoingId);

            if (! $outgoing) {
                return;
            }

            $outstanding = $outgoing->quantity - $outgoing->returned_quantity;

            if ($quantity > $outstanding) {
                $validator->errors()->add(
                    'quantity',
                    "Jumlah pengembalian ({$quantity}) melebihi saldo yang belum dikembalikan ({$outstanding}). (BR-005)"
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'outgoing_transaction_id.required' => 'Transaksi keluar wajib dipilih.',
            'outgoing_transaction_id.exists'   => 'Transaksi keluar tidak valid.',
            'return_date.required'             => 'Tanggal kembali wajib diisi.',
            'return_date.before_or_equal'      => 'Tanggal tidak boleh lebih dari hari ini.',
            'quantity.required'                => 'Jumlah wajib diisi.',
            'quantity.min'                     => 'Jumlah minimal 1.',
            'condition.required'               => 'Kondisi palet wajib dipilih.',
            'condition.in'                     => 'Kondisi tidak valid.',
        ];
    }
}
