@extends('layouts.app')

@section('title', 'Tambah Customer')
@section('page-title', 'Tambah Customer')
@section('breadcrumb')
    Master Data &rsaquo; <a href="{{ route('customers.index') }}" class="hover:underline">Customer</a> &rsaquo; Tambah
@endsection

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

            <form method="POST" action="{{ route('customers.store') }}">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Kode --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kode Customer <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="code" value="{{ old('code') }}"
                            placeholder="Contoh: CST-001"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('code') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('status') ? 'border-red-400' : 'border-gray-200' }}">
                            <option value="active"   {{ old('status', 'active') === 'active'   ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Customer <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama lengkap customer"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            placeholder="021-xxxxxxxx"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    {{-- Alamat --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="address" rows="3"
                            placeholder="Alamat lengkap customer"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('address') }}</textarea>
                    </div>

                    {{-- Catatan --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="notes" rows="2"
                            placeholder="Catatan tambahan (opsional)"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('notes') }}</textarea>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Simpan
                    </button>
                    <a href="{{ route('customers.index') }}"
                        class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
