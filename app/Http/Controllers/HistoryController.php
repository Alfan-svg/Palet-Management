<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OutgoingTransaction;
use App\Models\PalletType;
use App\Models\ReturnTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $type      = $request->input('type', 'all'); // all | outgoing | return
        $customerId    = $request->input('customer');
        $palletTypeId  = $request->input('pallet_type');
        $dateFrom      = $request->input('date_from');
        $dateTo        = $request->input('date_to');

        $outgoings = collect();
        $returns   = collect();

        if (in_array($type, ['all', 'outgoing'])) {
            $q = OutgoingTransaction::with(['customer', 'palletType', 'createdBy']);
            if ($customerId)   $q->where('customer_id', $customerId);
            if ($palletTypeId) $q->where('pallet_type_id', $palletTypeId);
            if ($dateFrom)     $q->whereDate('transaction_date', '>=', $dateFrom);
            if ($dateTo)       $q->whereDate('transaction_date', '<=', $dateTo);
            $outgoings = $q->orderByDesc('transaction_date')->orderByDesc('id')->get();
        }

        if (in_array($type, ['all', 'return'])) {
            $q = ReturnTransaction::with(['customer', 'palletType', 'outgoingTransaction', 'createdBy']);
            if ($customerId)   $q->where('customer_id', $customerId);
            if ($palletTypeId) $q->where('pallet_type_id', $palletTypeId);
            if ($dateFrom)     $q->whereDate('return_date', '>=', $dateFrom);
            if ($dateTo)       $q->whereDate('return_date', '<=', $dateTo);
            $returns = $q->orderByDesc('return_date')->orderByDesc('id')->get();
        }

        // Gabungkan dan urutkan berdasarkan tanggal (terbaru dahulu)
        $history = collect();

        foreach ($outgoings as $trx) {
            $history->push([
                'type'       => 'outgoing',
                'date'       => $trx->transaction_date,
                'number'     => $trx->transaction_number,
                'customer'   => $trx->customer,
                'palletType' => $trx->palletType,
                'quantity'   => $trx->quantity,
                'detail'     => $trx,
                'route'      => route('outgoing.show', $trx),
            ]);
        }

        foreach ($returns as $ret) {
            $history->push([
                'type'       => 'return',
                'date'       => $ret->return_date,
                'number'     => $ret->return_number,
                'customer'   => $ret->customer,
                'palletType' => $ret->palletType,
                'quantity'   => $ret->quantity,
                'detail'     => $ret,
                'route'      => route('returns.show', $ret),
            ]);
        }

        // Sort: tanggal descending, lalu by ID descending
        $history = $history->sortByDesc('date')->values();

        // Manual paginate
        $page        = (int) $request->input('page', 1);
        $perPage     = 20;
        $total       = $history->count();
        $paginated   = $history->slice(($page - 1) * $perPage, $perPage)->values();

        $customers   = Customer::active()->orderBy('name')->get(['id', 'name']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name']);

        return view('history.index', compact(
            'paginated', 'total', 'page', 'perPage',
            'customers', 'palletTypes', 'type',
            'customerId', 'palletTypeId', 'dateFrom', 'dateTo'
        ));
    }
}
