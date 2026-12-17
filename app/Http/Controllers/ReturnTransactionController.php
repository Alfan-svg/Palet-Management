<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnTransactionRequest;
use App\Models\Customer;
use App\Models\OutgoingTransaction;
use App\Models\PalletType;
use App\Models\ReturnTransaction;
use App\Services\ReturnTransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnTransactionController extends Controller
{
    public function __construct(
        private readonly ReturnTransactionService $service
    ) {}

    public function index(Request $request): View
    {
        $query = ReturnTransaction::with(['customer', 'palletType', 'outgoingTransaction', 'createdBy']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('return_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($customerId = $request->input('customer')) {
            $query->where('customer_id', $customerId);
        }

        if ($palletTypeId = $request->input('pallet_type')) {
            $query->where('pallet_type_id', $palletTypeId);
        }

        if ($condition = $request->input('condition')) {
            $query->where('condition', $condition);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('return_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('return_date', '<=', $dateTo);
        }

        $returns     = $query->orderByDesc('return_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $customers   = Customer::active()->orderBy('name')->get(['id', 'name']);
        $palletTypes = PalletType::active()->orderBy('name')->get(['id', 'name']);

        return view('returns.index', compact('returns', 'customers', 'palletTypes'));
    }

    /**
     * Form tambah pengembalian.
     * Bisa diisi dari transaksi keluar tertentu (tombol "Catat Kembali" di outgoing/show).
     */
    public function create(Request $request): View
    {
        $customers    = Customer::active()->orderBy('name')->get(['id', 'name', 'code']);
        $selectedOutgoing = null;
        $openOutgoings    = collect();

        if ($outgoingId = $request->input('outgoing')) {
            $selectedOutgoing = OutgoingTransaction::with(['customer', 'palletType'])
                ->findOrFail($outgoingId);

            // Pastikan transaksi masih ada saldo
            if (! $selectedOutgoing->hasOutstanding()) {
                return redirect()->route('returns.create')
                    ->with('error', 'Transaksi tersebut sudah lunas.');
            }
        }

        // Jika customer sudah dipilih, ambil transaksi open-nya
        if ($customerId = $request->input('customer_id', $selectedOutgoing?->customer_id)) {
            $openOutgoings = OutgoingTransaction::with('palletType')
                ->where('customer_id', $customerId)
                ->whereIn('status', ['open', 'partial'])
                ->orderByDesc('transaction_date')
                ->get();
        }

        return view('returns.create', compact('customers', 'selectedOutgoing', 'openOutgoings'));
    }

    /**
     * API endpoint: ambil transaksi keluar terbuka untuk customer tertentu (AJAX).
     */
    public function getOpenOutgoings(Request $request): JsonResponse
    {
        $request->validate(['customer_id' => 'required|integer']);

        $outgoings = OutgoingTransaction::with('palletType')
            ->where('customer_id', $request->customer_id)
            ->whereIn('status', ['open', 'partial'])
            ->orderByDesc('transaction_date')
            ->get()
            ->map(fn ($t) => [
                'id'               => $t->id,
                'transaction_number' => $t->transaction_number,
                'transaction_date'   => $t->transaction_date->format('d/m/Y'),
                'pallet_type_name'   => $t->palletType->name,
                'quantity'           => $t->quantity,
                'returned_quantity'  => $t->returned_quantity,
                'outstanding'        => $t->outstanding_quantity,
            ]);

        return response()->json($outgoings);
    }

    public function store(ReturnTransactionRequest $request): RedirectResponse
    {
        try {
            $return = $this->service->store(array_merge(
                $request->validated(),
                ['created_by' => auth()->id()]
            ));

            return redirect()->route('returns.show', $return)
                ->with('success', 'Pengembalian palet berhasil disimpan.');
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(ReturnTransaction $return): View
    {
        $return->load(['customer', 'palletType', 'outgoingTransaction', 'createdBy']);

        return view('returns.show', compact('return'));
    }

    public function edit(ReturnTransaction $return): View
    {
        // Return transaction tidak bisa diedit, hanya bisa dihapus dan dibuat ulang
        return redirect()->route('returns.show', $return)
            ->with('error', 'Transaksi pengembalian tidak dapat diedit. Hapus dan buat ulang jika diperlukan.');
    }

    public function update(Request $request, ReturnTransaction $return): RedirectResponse
    {
        return redirect()->route('returns.show', $return)
            ->with('error', 'Transaksi pengembalian tidak dapat diedit.');
    }

    public function destroy(ReturnTransaction $return): RedirectResponse
    {
        try {
            $this->service->destroy($return);

            return redirect()->route('returns.index')
                ->with('success', 'Catatan pengembalian berhasil dihapus dan saldo telah dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
