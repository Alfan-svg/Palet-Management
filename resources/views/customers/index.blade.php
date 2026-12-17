@extends('layouts.app')

@section('title', 'Customer')
@section('page-title', 'Customer')
@section('breadcrumb')
    Master Data &rsaquo; Customer
@endsection

@section('content')

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h2 class="text-sm text-gray-500">Total: <strong class="text-gray-800">{{ $customers->total() }}</strong> customer</h2>
        </div>
        <a href="{{ route('customers.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Customer
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('customers.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, kode, atau telepon..."
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Semua Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <button type="submit"
                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                Cari
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('customers.index') }}"
                    class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 w-10">#</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Kode</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Nama Customer</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden md:table-cell">Telepon</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden lg:table-cell">Alamat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $i => $customer)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-400 text-xs">
                                {{ $customers->firstItem() + $i }}
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600">
                                {{ $customer->code }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('customers.show', $customer) }}"
                                    class="font-medium text-gray-800 hover:text-blue-600 transition">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-500 hidden md:table-cell">
                                {{ $customer->phone ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-gray-500 hidden lg:table-cell max-w-xs truncate">
                                {{ $customer->address ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :color="$customer->status === 'active' ? 'green' : 'gray'">
                                    {{ $customer->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('customers.show', $customer) }}"
                                        class="text-gray-400 hover:text-blue-600 transition" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer) }}"
                                        class="text-gray-400 hover:text-yellow-600 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button
                                        onclick="openConfirmModal('{{ route('customers.destroy', $customer) }}', 'Hapus customer {{ addslashes($customer->name) }}?')"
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
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400 text-sm">
                                Belum ada data customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

@endsection
