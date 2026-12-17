@extends('layouts.app')

@section('title', 'Catat Palet Kembali')
@section('page-title', 'Catat Palet Kembali')
@section('breadcrumb')
    Transaksi &rsaquo; <a href="{{ route('returns.index') }}" class="hover:underline">Palet Kembali</a> &rsaquo; Tambah
@endsection

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

            <form method="POST" action="{{ route('returns.store') }}" id="return-form">
                @csrf

                {{-- Step 1: Pilih Customer --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Customer <span class="text-red-500">*</span>
                    </label>
                    <select name="customer_id" id="customer-select"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Pilih Customer —</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ (old('customer_id') == $customer->id || ($selectedOutgoing && $selectedOutgoing->customer_id == $customer->id)) ? 'selected' : '' }}>
                                [{{ $customer->code }}] {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Step 2: Pilih Transaksi Keluar --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Referensi Transaksi Keluar <span class="text-red-500">*</span>
                        <span class="font-normal text-gray-400">(BR-003)</span>
                    </label>
                    <select name="outgoing_transaction_id" id="outgoing-select"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                               {{ $errors->has('outgoing_transaction_id') ? 'border-red-400' : 'border-gray-200' }}">
                        <option value="">— Pilih dulu customer —</option>
                        @foreach($openOutgoings as $outgoing)
                            <option value="{{ $outgoing->id }}"
                                data-outstanding="{{ $outgoing->outstanding_quantity }}"
                                data-pallet="{{ $outgoing->palletType->name }}"
                                {{ (old('outgoing_transaction_id') == $outgoing->id || ($selectedOutgoing && $selectedOutgoing->id == $outgoing->id)) ? 'selected' : '' }}>
                                {{ $outgoing->transaction_number }} — {{ $outgoing->palletType->name }}
                                (sisa: {{ $outgoing->outstanding_quantity }})
                            </option>
                        @endforeach
                    </select>
                    @error('outgoing_transaction_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info transaksi keluar yang dipilih --}}
                <div id="outgoing-info" class="mb-5 hidden">
                    <div class="p-3 bg-blue-50 border border-blue-100 rounded-lg text-sm">
                        <p class="text-blue-700">
                            Jenis Palet: <strong id="info-pallet"></strong> &bull;
                            Saldo Belum Kembali: <strong id="info-outstanding" class="text-orange-600"></strong> unit
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="return_date"
                            value="{{ old('return_date', now()->format('Y-m-d')) }}"
                            max="{{ now()->format('Y-m-d') }}"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('return_date') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('return_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jumlah Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity" id="quantity-input"
                            value="{{ old('quantity') }}"
                            min="1" max="99999" placeholder="0"
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   {{ $errors->has('quantity') ? 'border-red-400' : 'border-gray-200' }}">
                        @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p id="quantity-warning" class="text-orange-500 text-xs mt-1 hidden">
                            Melebihi saldo yang tersedia!
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kondisi Palet <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach(['good' => ['Baik', 'green'], 'damaged' => ['Rusak', 'yellow'], 'lost' => ['Hilang', 'red']] as $val => [$label, $color])
                                @php
                                    $colors = [
                                        'green'  => 'border-green-300 bg-green-50 text-green-700',
                                        'yellow' => 'border-yellow-300 bg-yellow-50 text-yellow-700',
                                        'red'    => 'border-red-300 bg-red-50 text-red-700',
                                    ];
                                @endphp
                                <label class="condition-option cursor-pointer border-2 rounded-lg p-3 text-center transition
                                              {{ old('condition') === $val ? $colors[$color] : 'border-gray-200 hover:border-gray-300' }}"
                                       data-color="{{ $colors[$color] }}">
                                    <input type="radio" name="condition" value="{{ $val }}"
                                        class="sr-only"
                                        {{ old('condition') === $val ? 'checked' : '' }}>
                                    <p class="font-medium text-sm">{{ $label }}</p>
                                    @if($val === 'lost')
                                        <p class="text-xs mt-0.5 opacity-70">Tidak fisik</p>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        @error('condition') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="notes" rows="2" placeholder="Catatan kondisi, nomor surat jalan, dll (opsional)"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('notes') }}</textarea>
                    </div>

                </div>

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                        Simpan Pengembalian
                    </button>
                    <a href="{{ route('returns.index') }}"
                        class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const customerSelect  = document.getElementById('customer-select');
    const outgoingSelect  = document.getElementById('outgoing-select');
    const outgoingInfo    = document.getElementById('outgoing-info');
    const infoPallet      = document.getElementById('info-pallet');
    const infoOutstanding = document.getElementById('info-outstanding');
    const quantityInput   = document.getElementById('quantity-input');
    const quantityWarning = document.getElementById('quantity-warning');

    let currentOutstanding = 0;

    // Saat customer berubah — AJAX ambil transaksi open
    customerSelect.addEventListener('change', function () {
        const customerId = this.value;

        outgoingSelect.innerHTML = '<option value="">— Memuat... —</option>';
        outgoingInfo.classList.add('hidden');

        if (!customerId) {
            outgoingSelect.innerHTML = '<option value="">— Pilih dulu customer —</option>';
            return;
        }

        fetch(`{{ route('api.open-outgoings') }}?customer_id=${customerId}`)
            .then(res => res.json())
            .then(data => {
                outgoingSelect.innerHTML = '<option value="">— Pilih Transaksi —</option>';
                if (data.length === 0) {
                    outgoingSelect.innerHTML += '<option disabled>Tidak ada transaksi yang belum lunas</option>';
                    return;
                }
                data.forEach(t => {
                    outgoingSelect.innerHTML += `<option value="${t.id}"
                        data-outstanding="${t.outstanding}"
                        data-pallet="${t.pallet_type_name}">
                        ${t.transaction_number} — ${t.pallet_type_name} (sisa: ${t.outstanding})
                    </option>`;
                });
            })
            .catch(() => {
                outgoingSelect.innerHTML = '<option value="">Gagal memuat data</option>';
            });
    });

    // Saat transaksi keluar dipilih — tampilkan info saldo
    outgoingSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const outstanding = parseInt(selected.getAttribute('data-outstanding') || 0);
        const pallet = selected.getAttribute('data-pallet') || '';

        currentOutstanding = outstanding;

        if (this.value && outstanding) {
            infoPallet.textContent = pallet;
            infoOutstanding.textContent = outstanding;
            outgoingInfo.classList.remove('hidden');
            quantityInput.max = outstanding;
        } else {
            outgoingInfo.classList.add('hidden');
            currentOutstanding = 0;
        }

        validateQuantity();
    });

    // Validasi jumlah real-time
    quantityInput.addEventListener('input', validateQuantity);

    function validateQuantity() {
        const qty = parseInt(quantityInput.value || 0);
        if (currentOutstanding > 0 && qty > currentOutstanding) {
            quantityWarning.classList.remove('hidden');
        } else {
            quantityWarning.classList.add('hidden');
        }
    }

    // Kondisi radio styling
    document.querySelectorAll('.condition-option').forEach(label => {
        label.addEventListener('click', function () {
            document.querySelectorAll('.condition-option').forEach(l => {
                l.className = l.className.replace(/(border-green-300|bg-green-50|text-green-700|border-yellow-300|bg-yellow-50|text-yellow-700|border-red-300|bg-red-50|text-red-700)/g, '');
                l.classList.add('border-gray-200');
            });
            this.classList.remove('border-gray-200');
            const colorClasses = this.getAttribute('data-color').split(' ');
            colorClasses.forEach(c => this.classList.add(c));
        });
    });

    // Init jika sudah ada selectedOutgoing dari PHP
    @if($selectedOutgoing)
    window.addEventListener('DOMContentLoaded', () => {
        const opt = outgoingSelect.querySelector(`option[value="{{ $selectedOutgoing->id }}"]`);
        if (opt) {
            currentOutstanding = {{ $selectedOutgoing->outstanding_quantity }};
            infoPallet.textContent = "{{ $selectedOutgoing->palletType->name }}";
            infoOutstanding.textContent = currentOutstanding;
            outgoingInfo.classList.remove('hidden');
        }
    });
    @endif
</script>
@endpush
