<?php

namespace App\Http\Controllers;

use App\Http\Requests\PalletTypeRequest;
use App\Models\PalletType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PalletTypeController extends Controller
{
    public function index(Request $request): View
    {
        $query = PalletType::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $palletTypes = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('pallet-types.index', compact('palletTypes'));
    }

    public function create(): View
    {
        return view('pallet-types.create');
    }

    public function store(PalletTypeRequest $request): RedirectResponse
    {
        PalletType::create($request->validated());

        return redirect()->route('pallet-types.index')
            ->with('success', 'Jenis palet berhasil ditambahkan.');
    }

    public function show(PalletType $palletType): View
    {
        $summary = [
            'total_out'       => $palletType->outgoingTransactions()->sum('quantity'),
            'total_returned'  => $palletType->outgoingTransactions()->sum('returned_quantity'),
            'total_outstanding' => $palletType->outgoingTransactions()
                ->selectRaw('SUM(quantity - returned_quantity)')
                ->value('SUM(quantity - returned_quantity)') ?? 0,
        ];

        $recentTransactions = $palletType->outgoingTransactions()
            ->with('customer')
            ->latest()
            ->take(10)
            ->get();

        return view('pallet-types.show', compact('palletType', 'summary', 'recentTransactions'));
    }

    public function edit(PalletType $palletType): View
    {
        return view('pallet-types.edit', compact('palletType'));
    }

    public function update(PalletTypeRequest $request, PalletType $palletType): RedirectResponse
    {
        $palletType->update($request->validated());

        return redirect()->route('pallet-types.index')
            ->with('success', 'Jenis palet berhasil diperbarui.');
    }

    public function destroy(PalletType $palletType): RedirectResponse
    {
        $inUse = $palletType->outgoingTransactions()
            ->whereIn('status', ['open', 'partial'])
            ->count();

        if ($inUse > 0) {
            return back()->with('error', 'Jenis palet tidak dapat dihapus karena masih memiliki transaksi aktif.');
        }

        $palletType->delete();

        return redirect()->route('pallet-types.index')
            ->with('success', 'Jenis palet berhasil dihapus.');
    }
}
