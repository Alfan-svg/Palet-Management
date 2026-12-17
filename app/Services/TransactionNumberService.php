<?php

namespace App\Services;

use App\Models\OutgoingTransaction;
use App\Models\ReturnTransaction;

class TransactionNumberService
{
    /**
     * Generate nomor transaksi keluar: OUT-YYYYMM-XXXX
     * BR-001: Setiap transaksi memiliki nomor unik.
     */
    public function generateOutgoingNumber(): string
    {
        $prefix = 'OUT-' . now()->format('Ym') . '-';

        $last = OutgoingTransaction::withTrashed()
            ->where('transaction_number', 'like', $prefix . '%')
            ->orderByDesc('transaction_number')
            ->value('transaction_number');

        $sequence = $last
            ? (int) substr($last, strlen($prefix)) + 1
            : 1;

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor pengembalian: RET-YYYYMM-XXXX
     * BR-001: Setiap transaksi memiliki nomor unik.
     */
    public function generateReturnNumber(): string
    {
        $prefix = 'RET-' . now()->format('Ym') . '-';

        $last = ReturnTransaction::withTrashed()
            ->where('return_number', 'like', $prefix . '%')
            ->orderByDesc('return_number')
            ->value('return_number');

        $sequence = $last
            ? (int) substr($last, strlen($prefix)) + 1
            : 1;

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
