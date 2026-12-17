<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OutgoingTransaction;
use App\Models\PalletType;
use App\Models\ReturnTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportType  = $request->input('report', 'outgoing');
        $dateFrom    = $request->input('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo      = $request->input('date_to', now()->format('Y-m-d'));
        $customerId  = $request->input('customer');
        $palletTypeId = $request->input('pallet_type');

        $data        = collect();
        $totals      = [];

        switch ($reportType) {
            case 'outgoing':
                $data   = $this->reportOutgoing($dateFrom, $dateTo, $customerId, $palletTypeId);
                $totals = ['quantity' => $data->sum('quantity')];
                break;

            case 'return':
                $data   = $this->reportReturn($dateFrom, $dateTo, $customerId, $palletTypeId);
                $totals = ['quantity' => $data->sum('quantity')];
                break;

            case 'balance':
                $data   = $this->reportBalance($customerId, $palletTypeId);
                $totals = [
                    'total_out'         => $data->sum('total_out'),
                    'total_returned'    => $data->sum('total_returned'),
                    'total_outstanding' => $data->sum('outstanding'),
                ];
                break;

            case 'outstanding':
                $data   = $this->reportOutstanding($customerId, $palletTypeId);
                $totals = ['outstanding' => $data->sum('outstanding')];
                break;

            case 'damaged':
                $data   = $this->reportByCondition('damaged', $dateFrom, $dateTo, $customerId);
                $totals = ['quantity' => $data->sum('quantity')];
                break;

            case 'lost':
                $data   = $this->reportByCondition('lost', $dateFrom, $dateTo, $customerId);
                $totals = ['quantity' => $data->sum('quantity')];
                break;
        }

        $customers   = Customer::active()->orderBy('name')->get(['id', 'name']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name']);

        return view('reports.index', compact(
            'reportType', 'data', 'totals',
            'dateFrom', 'dateTo',
            'customers', 'palletTypes',
            'customerId', 'palletTypeId'
        ));
    }

    private function reportOutgoing(string $from, string $to, ?string $customerId, ?string $palletTypeId)
    {
        $q = OutgoingTransaction::with(['customer', 'palletType', 'createdBy'])
            ->whereBetween('transaction_date', [$from, $to]);
        if ($customerId)   $q->where('customer_id', $customerId);
        if ($palletTypeId) $q->where('pallet_type_id', $palletTypeId);
        return $q->orderBy('transaction_date')->get();
    }

    private function reportReturn(string $from, string $to, ?string $customerId, ?string $palletTypeId)
    {
        $q = ReturnTransaction::with(['customer', 'palletType', 'outgoingTransaction', 'createdBy'])
            ->whereBetween('return_date', [$from, $to]);
        if ($customerId)   $q->where('customer_id', $customerId);
        if ($palletTypeId) $q->where('pallet_type_id', $palletTypeId);
        return $q->orderBy('return_date')->get();
    }

    private function reportBalance(?string $customerId, ?string $palletTypeId)
    {
        $q = DB::table('outgoing_transactions as ot')
            ->join('customers as c', 'c.id', '=', 'ot.customer_id')
            ->join('pallet_types as pt', 'pt.id', '=', 'ot.pallet_type_id')
            ->whereNull('ot.deleted_at')
            ->whereNull('c.deleted_at')
            ->whereNull('pt.deleted_at')
            ->select(
                'c.name as customer_name',
                'pt.name as pallet_type_name',
                DB::raw('SUM(ot.quantity) as total_out'),
                DB::raw('SUM(ot.returned_quantity) as total_returned'),
                DB::raw('SUM(ot.quantity - ot.returned_quantity) as outstanding')
            )
            ->groupBy('c.name', 'pt.name');
        if ($customerId)   $q->where('ot.customer_id', $customerId);
        if ($palletTypeId) $q->where('ot.pallet_type_id', $palletTypeId);
        return $q->orderBy('c.name')->get();
    }

    private function reportOutstanding(?string $customerId, ?string $palletTypeId)
    {
        return $this->reportBalance($customerId, $palletTypeId)
            ->where('outstanding', '>', 0)
            ->values();
    }

    private function reportByCondition(string $condition, string $from, string $to, ?string $customerId)
    {
        $q = ReturnTransaction::with(['customer', 'palletType', 'outgoingTransaction'])
            ->where('condition', $condition)
            ->whereBetween('return_date', [$from, $to]);
        if ($customerId) $q->where('customer_id', $customerId);
        return $q->orderBy('return_date')->get();
    }
}
