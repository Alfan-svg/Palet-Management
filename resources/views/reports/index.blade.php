@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('breadcrumb')
    Laporan
@endsection

@section('content')

    {{-- Report Type Tabs --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $tabs = [
                'outgoing'    => 'Palet Keluar',
                'return'      => 'Palet Kembali',
                'balance'     => 'Saldo Customer',
                'outstanding' => 'Belum Kembali',
                'damaged'     => 'Palet Rusak',
                'lost'        => 'Palet Hilang',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('reports.index', array_merge(request()->except('report', 'page'), ['report' => $key])) }}"
                class="px-4 py-2 text-sm font-medium rounded-lg transition
                       {{ $reportType === $key
                           ? 'bg-blue-600 text-white'
                           : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('reports.index') }}">
            <input type="hidden" name="report" value="{{ $reportType }}">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @if(!in_array($reportType, ['balance', 'outstanding']))
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                @endif
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Customer</label>
                    <select name="customer" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua Customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ $customerId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if(in_array($reportType, ['outgoing', 'return', 'balance', 'outstanding']))
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Jenis Palet</label>
                        <select name="pallet_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">Semua Jenis</option>
                            @foreach($palletTypes as $p)
                                <option value="{{ $p->id }}" {{ $palletTypeId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Tampilkan
                </button>
            </div>
        </form>
    </div>

    {{-- Report Content --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- Report Header --}}
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-gray-700">
                    Laporan {{ $tabs[$reportType] }}
                    @if(!in_array($reportType, ['balance', 'outstanding']))
                        <span class="font-normal text-gray-400 text-sm">
                            Periode: {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            &mdash; {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                        </span>
                    @endif
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $data->count() }} baris data</p>
            </div>
        </div>

        <div class="overflow-x-auto">

            {{-- ===== OUTGOING TABLE ===== --}}
            @if($reportType === 'outgoing')
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Transaksi</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Jumlah</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @php $statusLabel = ['open' => 'Belum Kembali', 'partial' => 'Sebagian', 'closed' => 'Lunas']; @endphp
                        @forelse($data as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-600">
                                    <a href="{{ route('outgoing.show', $row) }}" class="hover:text-blue-600">{{ $row->transaction_number }}</a>
                                </td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $row->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 text-gray-800">{{ $row->customer->name }}</td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $row->palletType->name }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold">{{ number_format($row->quantity) }}</td>
                                <td class="px-4 py-2.5 text-gray-500">{{ $statusLabel[$row->status] ?? $row->status }}</td>
                                <td class="px-4 py-2.5 text-gray-500">{{ $row->createdBy->name }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                    @if($data->count())
                        <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-semibold">
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-gray-600">Total</td>
                                <td class="px-4 py-3 text-right text-gray-800">{{ number_format($totals['quantity']) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

            {{-- ===== RETURN TABLE ===== --}}
            @elseif($reportType === 'return' || $reportType === 'damaged' || $reportType === 'lost')
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">No. Pengembalian</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Ref. Keluar</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Jumlah</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @php
                            $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
                            $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
                        @endphp
                        @forelse($data as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-600">
                                    <a href="{{ route('returns.show', $row) }}" class="hover:text-blue-600">{{ $row->return_number }}</a>
                                </td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $row->return_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-2.5 text-gray-800">{{ $row->customer->name }}</td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $row->palletType->name }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-500">
                                    <a href="{{ route('outgoing.show', $row->outgoingTransaction) }}" class="hover:text-blue-600">
                                        {{ $row->outgoingTransaction->transaction_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold">{{ number_format($row->quantity) }}</td>
                                <td class="px-4 py-2.5">
                                    <x-badge :color="$condColor[$row->condition]">{{ $condLabel[$row->condition] }}</x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                    @if($data->count())
                        <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-semibold">
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-gray-600">Total</td>
                                <td class="px-4 py-3 text-right text-gray-800">{{ number_format($totals['quantity']) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>

            {{-- ===== BALANCE / OUTSTANDING TABLE ===== --}}
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-600">Jenis Palet</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Keluar</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Total Kembali</th>
                            <th class="text-right px-4 py-3 font-semibold text-gray-600">Belum Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($data as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2.5 font-medium text-gray-800">{{ $row->customer_name }}</td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $row->pallet_type_name }}</td>
                                <td class="px-4 py-2.5 text-right text-gray-800">{{ number_format($row->total_out) }}</td>
                                <td class="px-4 py-2.5 text-right text-green-600">{{ number_format($row->total_returned) }}</td>
                                <td class="px-4 py-2.5 text-right font-bold {{ $row->outstanding > 0 ? 'text-orange-600' : 'text-gray-400' }}">
                                    {{ number_format($row->outstanding) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                    @if($data->count())
                        <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-semibold">
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-gray-600">Total</td>
                                <td class="px-4 py-3 text-right text-gray-800">{{ number_format($totals['total_out'] ?? 0) }}</td>
                                <td class="px-4 py-3 text-right text-green-600">{{ number_format($totals['total_returned'] ?? 0) }}</td>
                                <td class="px-4 py-3 text-right text-orange-600">{{ number_format($totals['total_outstanding'] ?? $totals['outstanding'] ?? 0) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            @endif

        </div>
    </div>

@endsection
