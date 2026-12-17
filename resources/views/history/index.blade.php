@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('breadcrumb')
    Monitoring &rsaquo; Riwayat Transaksi
@endsection

@section('content')

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('history.index') }}">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                {{-- Jenis Transaksi --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Jenis Transaksi</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="all"      {{ $type === 'all'      ? 'selected' : '' }}>Semua</option>
                        <option value="outgoing" {{ $type === 'outgoing' ? 'selected' : '' }}>Palet Keluar</option>
                        <option value="return"   {{ $type === 'return'   ? 'selected' : '' }}>Palet Kembali</option>
                    </select>
                </div>
                {{-- Customer --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Customer</label>
                    <select name="customer" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ $customerId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Jenis Palet --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Jenis Palet</label>
                    <select name="pallet_type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua</option>
                        @foreach($palletTypes as $p)
                            <option value="{{ $p->id }}" {{ $palletTypeId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Tanggal Dari --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                {{-- Tanggal Sampai --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    <a href="{{ route('history.index') }}"
                        class="flex-1 px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-center">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Info jumlah --}}
    <div class="mb-3 text-sm text-gray-500">
        Menampilkan <strong class="text-gray-800">{{ $paginated->count() }}</strong> dari
        <strong class="text-gray-800">{{ $total }}</strong> transaksi
    </div>

    {{-- Timeline / Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 w-28">Jenis</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Nomor</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Customer</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden lg:table-cell">Jenis Palet</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Jumlah</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden md:table-cell">Info</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($paginated as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                @if($item['type'] === 'outgoing')
                                    <x-badge color="blue">Keluar</x-badge>
                                @else
                                    @php
                                        $cond = $item['detail']->condition;
                                        $condColor = ['good' => 'green', 'damaged' => 'yellow', 'lost' => 'red'];
                                    @endphp
                                    <x-badge :color="$condColor[$cond] ?? 'green'">Kembali</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                <a href="{{ $item['route'] }}" class="hover:text-blue-600">
                                    {{ $item['number'] }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $item['date']->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $item['customer']->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">
                                {{ $item['palletType']->name }}
                            </td>
                            <td class="px-4 py-3 text-right font-semibold
                                {{ $item['type'] === 'outgoing' ? 'text-blue-600' : 'text-green-600' }}">
                                {{ $item['type'] === 'outgoing' ? '+' : '-' }}{{ number_format($item['quantity']) }}
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-400 hidden md:table-cell">
                                @if($item['type'] === 'outgoing')
                                    @php
                                        $statusLabel = ['open' => 'Belum Kembali', 'partial' => 'Sebagian', 'closed' => 'Lunas'];
                                    @endphp
                                    {{ $statusLabel[$item['detail']->status] ?? '' }}
                                @else
                                    @php
                                        $condLabel = ['good' => 'Baik', 'damaged' => 'Rusak', 'lost' => 'Hilang'];
                                    @endphp
                                    Kondisi: {{ $condLabel[$item['detail']->condition] ?? '' }}
                                    &bull; Ref: <a href="{{ route('outgoing.show', $item['detail']->outgoing_transaction_id) }}"
                                        class="hover:text-blue-600 font-mono">
                                        {{ $item['detail']->outgoingTransaction->transaction_number }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Simple Pagination --}}
        @if($total > $perPage)
            <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
                <span>Halaman {{ $page }} dari {{ ceil($total / $perPage) }}</span>
                <div class="flex gap-2">
                    @if($page > 1)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}"
                            class="px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            &larr; Sebelumnya
                        </a>
                    @endif
                    @if($page < ceil($total / $perPage))
                        <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}"
                            class="px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            Berikutnya &rarr;
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

@endsection
