<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OutgoingTransaction;
use App\Models\PalletType;
use App\Models\ReturnTransaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_customers'    => Customer::active()->count(),
            'total_pallet_types' => PalletType::active()->count(),
            'total_outgoing'     => OutgoingTransaction::sum('quantity'),
            'total_returned'     => OutgoingTransaction::sum('returned_quantity'),
            'total_outstanding'  => OutgoingTransaction::selectRaw('SUM(quantity - returned_quantity)')->value('SUM(quantity - returned_quantity)') ?? 0,
            'total_damaged'      => ReturnTransaction::where('condition', 'damaged')->sum('quantity'),
            'total_lost'         => ReturnTransaction::where('condition', 'lost')->sum('quantity'),
        ];

        $recentOutgoing = OutgoingTransaction::with(['customer', 'palletType', 'createdBy'])
            ->latest()
            ->take(5)
            ->get();

        $recentReturns = ReturnTransaction::with(['customer', 'palletType', 'createdBy'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentOutgoing', 'recentReturns'));
    }
}
