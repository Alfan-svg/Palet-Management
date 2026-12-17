@extends('layouts.app')

@section('title', 'Monitoring Saldo Customer')
@section('page-title', 'Monitoring Saldo Customer')
@section('breadcrumb')
    Monitoring &rsaquo; Saldo Customer
@endsection

@section('content')

    {{-- Summary Cards --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Palet Keluar</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($summary['total_out']) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Sudah Kembali</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($summary['total_returned']) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Belum Kembali</p>
            <p class="text-2xl font-bold {{ $summary['total_outstanding'] > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                {{ number_format($summary['total_outstanding']) }}
            </p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('balance.index') }}" class="flex flex-col sm:flex-row gap-3 flex-wrap">
            <div class="flex-1 min-w-48">
                <select name="customer" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Semua Customer</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ request('customer') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-48">
                <select name="pallet_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Semua Jenis Palet</option>
                    @foreach($palletTypes as $p)
                        <option value="{{ $p->id }}" {{ request('pallet_type') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="outstanding_only" value="1"
                        {{ request('outstanding_only') ? 'checked' : '' }}
                        class="w-4 h-4 text-blue-600 rounded focus:ring-blue-400">
                    Tampilkan yang belum lunas saja
                </label>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                    Filter
                </button>
                @if(request()->hasAny(['customer','pallet_type','outstanding_only']))
                    <a href="{{ route('balance.index') }}"
                        class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Keluar</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Kembali</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Belum Kembali</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($balances as $row)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('customers.show', $row->customer_id) }}"
                                    class="font-medium text-gray-800 hover:text-blue-600 transition">
                                    {{ $row->customer_name }}
                                </a>
                                <p class="text-xs text-gray-400 font-mono">{{ $row->customer_code }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $row->pallet_type_name }}
                                <p class="text-xs text-gray-400 font-mono">{{ $row->pallet_type_code }}</p>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-800 font-semibold">
                                {{ number_format($row->total_out) }}
                            </td>
                            <td class="px-4 py-3 text-right text-green-600">
                                {{ number_format($row->total_returned) }}
                            </td>
                            <td class="px-4 py-3 text-right font-bold {{ $row->outstanding > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                                {{ number_format($row->outstanding) }}
                            </td>
                            <td class="px-4 py-3">
                                @if($row->outstanding <= 0)
                                    <x-badge color="green">Lunas</x-badge>
                                @elseif($row->total_returned > 0)
                                    <x-badge color="yellow">Sebagian</x-badge>
                                @else
                                    <x-badge color="red">Belum Kembali</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('outgoing.index', ['customer' => $row->customer_id, 'pallet_type' => $row->pallet_type_id]) }}"
                                    class="text-xs text-blue-600 hover:underline">
                                    Lihat Transaksi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                                Belum ada data saldo customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($balances->count() > 0)
                    <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                        <tr>
                            <td colspan="2" class="px-4 py-3 font-semibold text-gray-600 text-sm">Total</td>
                            <td class="px-4 py-3 text-right font-bold text-gray-800">{{ number_format($summary['total_out']) }}</td>
                            <td class="px-4 py-3 text-right font-bold text-green-600">{{ number_format($summary['total_returned']) }}</td>
                            <td class="px-4 py-3 text-right font-bold {{ $summary['total_outstanding'] > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                                {{ number_format($summary['total_outstanding']) }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

@endsection
