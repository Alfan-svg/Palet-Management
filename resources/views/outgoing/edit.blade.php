@extends('layouts.app')

@section('title', 'Edit Transaksi Keluar')
@section('page-title', 'Edit Transaksi Keluar')
@section('breadcrumb')
    Transaksi &rsaquo; <a href="{{ route('outgoing.index') }}" class="hover:underline">Palet Keluar</a> &rsaquo; Edit
@endsection

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

            <div class="mb-5 p-3 bg-gray-50 border border-gray-200 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <div>
                    <p class="text-xs text-gray-400">Nomor Transaksi</p>
                    <p class="font-mono font-semibold text-gray-700">{{ $outgoing->transaction_number }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('outgoing.update', $outgoing) }}">
                @csrf
                @method('PUT')

                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Keluar <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="transaction_date"
                            value="{{ old('transaction_date', $outgoing->transaction_date->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('transaction_date') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('transaction_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Customer <span class="text-red-500">*</span>
                        </label>
                        <select name="customer_id"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('customer_id') ? 'border-red-400' : 'border-gray-200' }}">
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id', $outgoing->customer_id) == $customer->id ? 'selected' : '' }}>
                                    [{{ $customer->code }}] {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jenis Palet <span class="text-red-500">*</span>
                        </label>
                        <select name="pallet_type_id"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('pallet_type_id') ? 'border-red-400' : 'border-gray-200' }}">
                            @foreach($palletTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('pallet_type_id', $outgoing->pallet_type_id) == $type->id ? 'selected' : '' }}>
                                    [{{ $type->code }}] {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('pallet_type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jumlah Palet <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity"
                            value="{{ old('quantity', $outgoing->quantity) }}"
                            min="1" max="99999"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('quantity') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="notes" rows="3"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('notes', $outgoing->notes) }}</textarea>
                    </div>

                </div>

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Perbarui
                    </button>
                    <a href="{{ route('outgoing.show', $outgoing) }}"
                        class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
