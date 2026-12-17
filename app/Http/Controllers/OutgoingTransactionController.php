<?php

namespace App\Http\Controllers;

use App\Http\Requests\OutgoingTransactionRequest;
use App\Models\Customer;
use App\Models\OutgoingTransaction;
use App\Models\PalletType;
use App\Services\TransactionNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OutgoingTransactionController extends Controller
{
    public function __construct(
        private readonly TransactionNumberService $numberService
    ) {}

    public function index(Request $request): View
    {
        $query = OutgoingTransaction::with(['customer', 'palletType', 'createdBy']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($customerId = $request->input('customer')) {
            $query->where('customer_id', $customerId);
        }

        if ($palletTypeId = $request->input('pallet_type')) {
            $query->where('pallet_type_id', $palletTypeId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        $transactions = $query->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $customers    = Customer::active()->orderBy('name')->get(['id', 'name']);
        $palletTypes  = PalletType::active()->orderBy('name')->get(['id', 'name']);

        return view('outgoing.index', compact('transactions', 'customers', 'palletTypes'));
    }

    public function create(): View
    {
        $customers   = Customer::active()->orderBy('name')->get(['id', 'name', 'code']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name', 'code']);
        $nextNumber  = $this->numberService->generateOutgoingNumber();

        return view('outgoing.create', compact('customers', 'palletTypes', 'nextNumber'));
    }

    public function store(OutgoingTransactionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            OutgoingTransaction::create([
                'transaction_number' => $this->numberService->generateOutgoingNumber(),
                'transaction_date'   => $request->transaction_date,
                'customer_id'        => $request->customer_id,
                'pallet_type_id'     => $request->pallet_type_id,
                'quantity'           => $request->quantity,
                'returned_quantity'  => 0,
                'created_by'         => auth()->id(),
                'notes'              => $request->notes,
                'status'             => 'open',
            ]);
        });

        return redirect()->route('outgoing.index')
            ->with('success', 'Transaksi palet keluar berhasil disimpan.');
    }

    public function show(OutgoingTransaction $outgoing): View
    {
        $outgoing->load(['customer', 'palletType', 'createdBy', 'returnTransactions.createdBy']);

        return view('outgoing.show', compact('outgoing'));
    }

    public function edit(OutgoingTransaction $outgoing): View
    {
        // Hanya bisa edit jika belum ada pengembalian
        if ($outgoing->returned_quantity > 0) {
            return redirect()->route('outgoing.show', $outgoing)
                ->with('error', 'Transaksi yang sudah memiliki pengembalian tidak dapat diedit.');
        }

        $customers   = Customer::active()->orderBy('name')->get(['id', 'name', 'code']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name', 'code']);

        return view('outgoing.edit', compact('outgoing', 'customers', 'palletTypes'));
    }

    public function update(OutgoingTransactionRequest $request, OutgoingTransaction $outgoing): RedirectResponse
    {
        if ($outgoing->returned_quantity > 0) {
            return back()->with('error', 'Transaksi yang sudah memiliki pengembalian tidak dapat diedit.');
        }

        $outgoing->update([
            'transaction_date' => $request->transaction_date,
            'customer_id'      => $request->customer_id,
            'pallet_type_id'   => $request->pallet_type_id,
            'quantity'         => $request->quantity,
            'notes'            => $request->notes,
        ]);

        return redirect()->route('outgoing.show', $outgoing)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(OutgoingTransaction $outgoing): RedirectResponse
    {
        if ($outgoing->returned_quantity > 0) {
            return back()->with('error', 'Transaksi yang sudah memiliki pengembalian tidak dapat dihapus.');
        }

        $outgoing->delete();

        return redirect()->route('outgoing.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
