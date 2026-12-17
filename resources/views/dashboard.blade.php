@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Beranda')

@section('content')

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Palet Keluar</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_outgoing']) }}</p>
            <p class="text-xs text-blue-500 mt-1">Semua waktu</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Sudah Kembali</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($stats['total_returned']) }}</p>
            <p class="text-xs text-green-500 mt-1">Semua waktu</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Belum Kembali</p>
            <p class="text-2xl font-bold text-orange-600">{{ number_format($stats['total_outstanding']) }}</p>
            <p class="text-xs text-orange-500 mt-1">Di tangan customer</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Palet Rusak / Hilang</p>
            <p class="text-2xl font-bold text-red-600">
                {{ number_format($stats['total_damaged'] + $stats['total_lost']) }}
            </p>
            <p class="text-xs text-red-500 mt-1">
                Rusak: {{ $stats['total_damaged'] }} &bull; Hilang: {{ $stats['total_lost'] }}
            </p>
        </div>
    </div>

    {{-- Second row --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Customer Aktif</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_customers']) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Jenis Palet</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_pallet_types']) }}</p>
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Transaksi Keluar Terbaru --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Palet Keluar Terbaru</h3>
                <a href="{{ route('outgoing.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentOutgoing as $trx)
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $trx->customer->name }}</p>
                            <p class="text-xs text-gray-400">
                                {{ $trx->transaction_number }} &bull; {{ $trx->transaction_date->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-semibold text-gray-800">{{ number_format($trx->quantity) }}</p>
                            <p class="text-xs text-gray-400">{{ $trx->palletType->name }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-gray-400 text-center">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>

        {{-- Transaksi Kembali Terbaru --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Palet Kembali Terbaru</h3>
                <a href="{{ route('returns.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentReturns as $ret)
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $ret->customer->name }}</p>
                            <p class="text-xs text-gray-400">
                                {{ $ret->return_number }} &bull; {{ $ret->return_date->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-semibold text-gray-800">{{ number_format($ret->quantity) }}</p>
                            @php
                                $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
                                $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
                            @endphp
                            <x-badge :color="$condColor[$ret->condition] ?? 'gray'">
                                {{ $condLabel[$ret->condition] ?? $ret->condition }}
                            </x-badge>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-gray-400 text-center">Belum ada pengembalian.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection
