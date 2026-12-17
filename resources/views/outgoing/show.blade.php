@extends('layouts.app')

@section('title', 'Detail Transaksi Keluar')
@section('page-title', 'Detail Transaksi Keluar')
@section('breadcrumb')
    Transaksi &rsaquo; <a href="{{ route('outgoing.index') }}" class="hover:underline">Palet Keluar</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-4xl space-y-5">

        @php
            $statusColor = ['open' => 'red', 'partial' => 'yellow', 'closed' => 'green'];
            $statusLabel = ['open' => 'Belum Kembali', 'partial' => 'Sebagian', 'closed' => 'Lunas'];
        @endphp

        {{-- Header Card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 flex-wrap mb-2">
                        <h2 class="font-mono font-bold text-lg text-gray-800">{{ $outgoing->transaction_number }}</h2>
                        <x-badge :color="$statusColor[$outgoing->status]">
                            {{ $statusLabel[$outgoing->status] }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-gray-500">
                        Dicatat oleh {{ $outgoing->createdBy->name }} pada {{ $outgoing->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    @if($outgoing->returned_quantity === 0)
                        <a href="{{ route('outgoing.edit', $outgoing) }}"
                            class="text-sm bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium px-4 py-2 rounded-lg border border-yellow-200 transition">
                            Edit
                        </a>
                    @endif
                    @if($outgoing->hasOutstanding())
                        <a href="{{ route('returns.create', ['outgoing' => $outgoing->id]) }}"
                            class="text-sm bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg transition">
                            Catat Kembali
                        </a>
                    @endif
                </div>
            </div>

            {{-- Detail --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-5 pt-4 border-t border-gray-100 text-sm">
                <div>
                    <p class="text-gray-400 mb-0.5">Tanggal Keluar</p>
                    <p class="font-medium text-gray-700">{{ $outgoing->transaction_date->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Customer</p>
                    <a href="{{ route('customers.show', $outgoing->customer) }}"
                        class="font-medium text-blue-600 hover:underline">
                        {{ $outgoing->customer->name }}
                    </a>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Jenis Palet</p>
                    <p class="font-medium text-gray-700">{{ $outgoing->palletType->name }}</p>
                </div>
                @if($outgoing->notes)
                    <div>
                        <p class="text-gray-400 mb-0.5">Keterangan</p>
                        <p class="text-gray-700">{{ $outgoing->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Total Keluar</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($outgoing->quantity) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Sudah Kembali</p>
                <p class="text-3xl font-bold text-green-600">{{ number_format($outgoing->returned_quantity) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
                <p class="text-xs text-gray-500 mb-1">Belum Kembali</p>
                <p class="text-3xl font-bold {{ $outgoing->outstanding_quantity > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                    {{ number_format($outgoing->outstanding_quantity) }}
                </p>
            </div>
        </div>

        {{-- Riwayat Pengembalian --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Riwayat Pengembalian</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Pengembalian</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Jumlah</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Kondisi</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden md:table-cell">Petugas</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($outgoing->returnTransactions as $ret)
                            @php
                                $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
                                $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                    <a href="{{ route('returns.show', $ret) }}" class="hover:text-blue-600">
                                        {{ $ret->return_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $ret->return_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-800">{{ number_format($ret->quantity) }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :color="$condColor[$ret->condition]">
                                        {{ $condLabel[$ret->condition] }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $ret->createdBy->name }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button
                                        onclick="openConfirmModal('{{ route('returns.destroy', $ret) }}', 'Hapus catatan pengembalian {{ addslashes($ret->return_number) }}? Saldo akan dikembalikan.')"
                                        class="text-gray-400 hover:text-red-600 transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada pengembalian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
