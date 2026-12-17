<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PalletType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BalanceController extends Controller
{
    public function index(Request $request): View
    {
        // Query saldo per customer per jenis palet
        $query = DB::table('outgoing_transactions as ot')
            ->join('customers as c', 'c.id', '=', 'ot.customer_id')
            ->join('pallet_types as pt', 'pt.id', '=', 'ot.pallet_type_id')
            ->whereNull('ot.deleted_at')
            ->whereNull('c.deleted_at')
            ->whereNull('pt.deleted_at')
            ->select(
                'c.id as customer_id',
                'c.name as customer_name',
                'c.code as customer_code',
                'pt.id as pallet_type_id',
                'pt.name as pallet_type_name',
                'pt.code as pallet_type_code',
                DB::raw('SUM(ot.quantity) as total_out'),
                DB::raw('SUM(ot.returned_quantity) as total_returned'),
                DB::raw('SUM(ot.quantity - ot.returned_quantity) as outstanding')
            )
            ->groupBy('c.id', 'c.name', 'c.code', 'pt.id', 'pt.name', 'pt.code');

        // Filter customer
        if ($customerId = $request->input('customer')) {
            $query->where('c.id', $customerId);
        }

        // Filter jenis palet
        if ($palletTypeId = $request->input('pallet_type')) {
            $query->where('pt.id', $palletTypeId);
        }

        // Filter tampilkan hanya yang masih outstanding
        if ($request->boolean('outstanding_only', false)) {
            $query->havingRaw('SUM(ot.quantity - ot.returned_quantity) > 0');
        }

        $balances    = $query->orderBy('c.name')->orderBy('pt.name')->get();
        $customers   = Customer::active()->orderBy('name')->get(['id', 'name']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name']);

        // Ringkasan total
        $summary = [
            'total_out'         => $balances->sum('total_out'),
            'total_returned'    => $balances->sum('total_returned'),
            'total_outstanding' => $balances->sum('outstanding'),
        ];

        return view('balance.index', compact('balances', 'customers', 'palletTypes', 'summary'));
    }
}
