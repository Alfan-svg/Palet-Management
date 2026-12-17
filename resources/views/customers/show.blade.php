@extends('layouts.app')

@section('title', 'Detail Customer')
@section('page-title', 'Detail Customer')
@section('breadcrumb')
    Master Data &rsaquo; <a href="{{ route('customers.index') }}" class="hover:underline">Customer</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-4xl space-y-5">

        {{-- Info Card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <h2 class="text-lg font-bold text-gray-800">{{ $customer->name }}</h2>
                        <x-badge :color="$customer->status === 'active' ? 'green' : 'gray'">
                            {{ $customer->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-gray-500 font-mono">{{ $customer->code }}</p>
                </div>
                <a href="{{ route('customers.edit', $customer) }}"
                    class="flex-shrink-0 text-sm bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium px-4 py-2 rounded-lg border border-yellow-200 transition">
                    Edit
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5 pt-4 border-t border-gray-100 text-sm">
                <div>
                    <p class="text-gray-400 mb-0.5">Telepon</p>
                    <p class="text-gray-700">{{ $customer->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Terdaftar</p>
                    <p class="text-gray-700">{{ $customer->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-gray-400 mb-0.5">Alamat</p>
                    <p class="text-gray-700">{{ $customer->address ?? '-' }}</p>
                </div>
                @if($customer->notes)
                    <div class="sm:col-span-2">
                        <p class="text-gray-400 mb-0.5">Catatan</p>
                        <p class="text-gray-700">{{ $customer->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Saldo per Jenis Palet --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Saldo Palet</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Keluar</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Kembali</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Belum Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($balanceSummary as $row)
                            <tr>
                                <td class="px-4 py-3 text-gray-800">{{ $row->palletType->name }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">{{ number_format($row->total_out) }}</td>
                                <td class="px-4 py-3 text-right text-green-600">{{ number_format($row->total_returned) }}</td>
                                <td class="px-4 py-3 text-right font-semibold {{ $row->outstanding > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                                    {{ number_format($row->outstanding) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Riwayat Transaksi Keluar --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Transaksi Keluar Terbaru</h3>
                <a href="{{ route('outgoing.index', ['customer' => $customer->id]) }}"
                    class="text-xs text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Transaksi</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Keluar</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Kembali</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($customer->outgoingTransactions->take(10) as $trx)
                            @php
                                $statusColor = ['open' => 'red', 'partial' => 'yellow', 'closed' => 'green'];
                                $statusLabel = ['open' => 'Belum Kembali', 'partial' => 'Sebagian', 'closed' => 'Lunas'];
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                    <a href="{{ route('outgoing.show', $trx) }}" class="hover:text-blue-600">
                                        {{ $trx->transaction_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $trx->palletType->name }}</td>
                                <td class="px-4 py-3 text-right text-gray-800">{{ number_format($trx->quantity) }}</td>
                                <td class="px-4 py-3 text-right text-green-600">{{ number_format($trx->returned_quantity) }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :color="$statusColor[$trx->status]">
                                        {{ $statusLabel[$trx->status] }}
                                    </x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
