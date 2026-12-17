<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $customers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'outgoingTransactions.palletType',
            'outgoingTransactions.createdBy',
        ]);

        $balanceSummary = $customer->outgoingTransactions()
            ->selectRaw('pallet_type_id,
                SUM(quantity) as total_out,
                SUM(returned_quantity) as total_returned,
                SUM(quantity - returned_quantity) as outstanding')
            ->with('palletType')
            ->groupBy('pallet_type_id')
            ->get();

        return view('customers.show', compact('customer', 'balanceSummary'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        // Cegah hapus jika masih ada saldo outstanding
        $outstanding = $customer->outgoingTransactions()
            ->whereIn('status', ['open', 'partial'])
            ->count();

        if ($outstanding > 0) {
            return back()->with('error', 'Customer tidak dapat dihapus karena masih memiliki palet yang belum dikembalikan.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
}
