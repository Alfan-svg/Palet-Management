@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User')
@section('breadcrumb')
    Administrasi &rsaquo; <a href="{{ route('users.index') }}" class="hover:underline">Manajemen User</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-2xl space-y-5">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-lg font-bold text-gray-800">{{ $user->name }}</h2>
                            @php $roleColor = ['admin' => 'purple', 'staff' => 'blue', 'supervisor' => 'yellow', 'manager' => 'green']; @endphp
                            <x-badge :color="$roleColor[$user->role] ?? 'gray'">{{ $user->role_label }}</x-badge>
                            <x-badge :color="$user->is_active ? 'green' : 'gray'">
                                {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </x-badge>
                        </div>
                        <p class="text-sm text-gray-500 mt-0.5">{{ $user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('users.edit', $user) }}"
                    class="flex-shrink-0 text-sm bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium px-4 py-2 rounded-lg border border-yellow-200 transition">
                    Edit
                </a>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-5 pt-4 border-t border-gray-100 text-sm">
                <div>
                    <p class="text-gray-400 mb-0.5">Terdaftar</p>
                    <p class="text-gray-700">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">Terakhir diperbarui</p>
                    <p class="text-gray-700">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
                <p class="text-xs text-gray-500 mb-1">Transaksi Keluar Dicatat</p>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_outgoing']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
                <p class="text-xs text-gray-500 mb-1">Pengembalian Dicatat</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($stats['total_returns']) }}</p>
            </div>
        </div>

    </div>
@endsection
