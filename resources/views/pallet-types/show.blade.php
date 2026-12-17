@extends('layouts.app')

@section('title', 'Detail Jenis Palet')
@section('page-title', 'Detail Jenis Palet')
@section('breadcrumb')
    Master Data &rsaquo; <a href="{{ route('pallet-types.index') }}" class="hover:underline">Jenis Palet</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-3xl space-y-5">

        {{-- Info Card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <h2 class="text-lg font-bold text-gray-800">{{ $palletType->name }}</h2>
                        <x-badge :color="$palletType->status === 'active' ? 'green' : 'gray'">
                            {{ $palletType->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-gray-500 font-mono">{{ $palletType->code }}</p>
                    @if($palletType->description)
                        <p class="text-sm text-gray-600 mt-2">{{ $palletType->description }}</p>
                    @endif
                </div>
                <a href="{{ route('pallet-types.edit', $palletType) }}"
                    class="flex-shrink-0 text-sm bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium px-4 py-2 rounded-lg border border-yellow-200 transition">
                    Edit
                </a>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Total Keluar</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($summary['total_out']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Total Kembali</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($summary['total_returned']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Belum Kembali</p>
                <p class="text-2xl font-bold {{ $summary['total_outstanding'] > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                    {{ number_format($summary['total_outstanding']) }}
                </p>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Transaksi Keluar Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Transaksi</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Keluar</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentTransactions as $trx)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                    <a href="{{ route('outgoing.show', $trx) }}" class="hover:text-blue-600">
                                        {{ $trx->transaction_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $trx->customer->name }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right text-gray-800">{{ number_format($trx->quantity) }}</td>
                                <td class="px-4 py-3 text-right text-green-600">{{ number_format($trx->returned_quantity) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
