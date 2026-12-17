@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')
@section('breadcrumb')
    Transaksi &rsaquo; <a href="{{ route('returns.index') }}" class="hover:underline">Palet Kembali</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-3xl space-y-5">

        @php
            $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
            $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
        @endphp

        {{-- Header --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 flex-wrap mb-2">
                        <h2 class="font-mono font-bold text-lg text-gray-800">{{ $return->return_number }}</h2>
                        <x-badge :color="$condColor[$return->condition]">
                            {{ $condLabel[$return->condition] }}
                        </x-badge>
                        @if(!$return->isPhysicalReturn())
                            <x-badge color="gray">Bukan Pengembalian Fisik</x-badge>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500">
                        Dicatat oleh {{ $return->createdBy->name }} pada {{ $return->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <button
                    onclick="openConfirmModal('{{ route('returns.destroy', $return) }}', 'Hapus catatan pengembalian ini? Saldo akan dikembalikan ke transaksi asal.')"
                    class="flex-shrink-0 text-sm bg-red-50 hover:bg-red-100 text-red-700 font-medium px-4 py-2 rounded-lg border border-red-200 transition">
                    Hapus
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-5 pt-4 border-t border-gray-100 text-sm">
                <div>
                    <p class="text-gray-400 mb-0.5">Tanggal Kembali</p>
                    <p class="font-medium text-gray-700">{{ $return->return_date->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Jumlah</p>
                    <p class="font-bold text-2xl text-gray-800">{{ number_format($return->quantity) }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Customer</p>
                    <a href="{{ route('customers.show', $return->customer) }}"
                        class="font-medium text-blue-600 hover:underline">
                        {{ $return->customer->name }}
                    </a>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Jenis Palet</p>
                    <p class="font-medium text-gray-700">{{ $return->palletType->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-gray-400 mb-0.5">Referensi Transaksi Keluar</p>
                    <a href="{{ route('outgoing.show', $return->outgoingTransaction) }}"
                        class="font-mono text-blue-600 hover:underline text-sm">
                        {{ $return->outgoingTransaction->transaction_number }}
                    </a>
                    <span class="text-gray-400 ml-2 text-xs">
                        ({{ $return->outgoingTransaction->transaction_date->format('d/m/Y') }})
                    </span>
                </div>
                @if($return->notes)
                    <div class="col-span-2 md:col-span-3">
                        <p class="text-gray-400 mb-0.5">Keterangan</p>
                        <p class="text-gray-700">{{ $return->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Info palet hilang --}}
        @if($return->condition === 'lost')
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="font-semibold">Palet Hilang (BR-008)</p>
                        <p class="mt-0.5">Palet ini tercatat sebagai hilang dan tidak termasuk pengembalian fisik.
                        Namun saldo tetap dianggap terpenuhi untuk transaksi referensi.</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Navigasi cepat --}}
        <div class="flex gap-3">
            <a href="{{ route('outgoing.show', $return->outgoingTransaction) }}"
                class="text-sm text-blue-600 hover:underline flex items-center gap-1">
                ← Lihat Transaksi Keluar
            </a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('customers.show', $return->customer) }}"
                class="text-sm text-blue-600 hover:underline">
                Lihat Customer
            </a>
        </div>

    </div>
@endsection
