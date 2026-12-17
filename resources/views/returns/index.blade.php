@extends('layouts.app')

@section('title', 'Palet Kembali')
@section('page-title', 'Palet Kembali')
@section('breadcrumb')
    Transaksi &rsaquo; Palet Kembali
@endsection

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <h2 class="text-sm text-gray-500">Total: <strong class="text-gray-800">{{ $returns->total() }}</strong> pengembalian</h2>
        <a href="{{ route('returns.create') }}"
            class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Catat Palet Kembali
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('returns.index') }}">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="col-span-2 md:col-span-1 lg:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari no. pengembalian / customer..."
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <select name="customer" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua Customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ request('customer') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="condition" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua Kondisi</option>
                        <option value="good"    {{ request('condition') === 'good'    ? 'selected' : '' }}>Baik</option>
                        <option value="damaged" {{ request('condition') === 'damaged' ? 'selected' : '' }}>Rusak</option>
                        <option value="lost"    {{ request('condition') === 'lost'    ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
                <div class="flex gap-2 col-span-2 md:col-span-1">
                    <button type="submit"
                        class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search','customer','condition','date_from','date_to']))
                        <a href="{{ route('returns.index') }}"
                            class="flex-1 px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-3">
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Pengembalian</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden lg:table-cell">Jenis Palet</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden md:table-cell">Ref. Keluar</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Jumlah</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Kondisi</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($returns as $ret)
                        @php
                            $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
                            $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                <a href="{{ route('returns.show', $ret) }}" class="hover:text-blue-600">
                                    {{ $ret->return_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $ret->return_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('customers.show', $ret->customer) }}"
                                    class="font-medium text-gray-800 hover:text-blue-600 transition">
                                    {{ $ret->customer->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-600 hidden lg:table-cell">{{ $ret->palletType->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-500 hidden md:table-cell">
                                <a href="{{ route('outgoing.show', $ret->outgoing_transaction_id) }}" class="hover:text-blue-600">
                                    {{ $ret->outgoingTransaction->transaction_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-800">{{ number_format($ret->quantity) }}</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$condColor[$ret->condition]">
                                    {{ $condLabel[$ret->condition] }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('returns.show', $ret) }}"
                                        class="text-gray-400 hover:text-blue-600 transition" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <button
                                        onclick="openConfirmModal('{{ route('returns.destroy', $ret) }}', 'Hapus pengembalian {{ addslashes($ret->return_number) }}? Saldo akan dikembalikan ke transaksi asal.')"
                                        class="text-gray-400 hover:text-red-600 transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-400">Belum ada data pengembalian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returns->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $returns->links() }}</div>
        @endif
    </div>

@endsection
