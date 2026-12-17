<?php

namespace App\Services;

use App\Models\OutgoingTransaction;
use App\Models\ReturnTransaction;
use Illuminate\Support\Facades\DB;

class ReturnTransactionService
{
    public function __construct(
        private readonly TransactionNumberService $numberService
    ) {}

    /**
     * Simpan transaksi pengembalian dan perbarui saldo transaksi keluar.
     *
     * BR-003: Return harus mengacu pada transaksi keluar.
     * BR-005: Jumlah pengembalian tidak boleh melebihi outstanding.
     * BR-008: Palet hilang tidak dihitung sebagai pengembalian fisik.
     */
    public function store(array $data): ReturnTransaction
    {
        return DB::transaction(function () use ($data) {
            /** @var OutgoingTransaction $outgoing */
            $outgoing = OutgoingTransaction::lockForUpdate()->findOrFail($data['outgoing_transaction_id']);

            $outstanding = $outgoing->quantity - $outgoing->returned_quantity;

            if ($data['quantity'] > $outstanding) {
                throw new \InvalidArgumentException(
                    "Jumlah pengembalian ({$data['quantity']}) melebihi saldo yang belum dikembalikan ({$outstanding}). BR-005"
                );
            }

            // Buat return transaction
            $return = ReturnTransaction::create([
                'return_number'           => $this->numberService->generateReturnNumber(),
                'return_date'             => $data['return_date'],
                'customer_id'             => $outgoing->customer_id,
                'outgoing_transaction_id' => $outgoing->id,
                'pallet_type_id'          => $outgoing->pallet_type_id,
                'quantity'                => $data['quantity'],
                'condition'               => $data['condition'],
                'created_by'              => $data['created_by'],
                'notes'                   => $data['notes'] ?? null,
            ]);

            // Perbarui returned_quantity di transaksi keluar
            $outgoing->returned_quantity += $data['quantity'];
            $outgoing->recalculateStatus();
            $outgoing->save();

            return $return;
        });
    }

    /**
     * Hapus transaksi pengembalian dan kembalikan saldo ke transaksi keluar.
     */
    public function destroy(ReturnTransaction $return): void
    {
        DB::transaction(function () use ($return) {
            /** @var OutgoingTransaction $outgoing */
            $outgoing = OutgoingTransaction::lockForUpdate()->findOrFail($return->outgoing_transaction_id);

            $outgoing->returned_quantity -= $return->quantity;
            if ($outgoing->returned_quantity < 0) {
                $outgoing->returned_quantity = 0;
            }
            $outgoing->recalculateStatus();
            $outgoing->save();

            $return->delete();
        });
    }
}
