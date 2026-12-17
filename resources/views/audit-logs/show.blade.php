@extends('layouts.app')

@section('title', 'Detail Audit Log')
@section('page-title', 'Detail Audit Log')
@section('breadcrumb')
    Administrasi &rsaquo; <a href="{{ route('audit-logs.index') }}" class="hover:underline">Audit Log</a> &rsaquo; Detail
@endsection

@section('content')
    <div class="max-w-4xl space-y-5">

        {{-- Header --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <x-badge :color="$auditLog->event_color">{{ $auditLog->event_label }}</x-badge>
                    <span class="text-sm font-semibold text-gray-700">{{ $auditLog->model_label }}</span>
                    <span class="text-sm text-gray-400 font-mono">#{{ $auditLog->auditable_id }}</span>
                </div>
                <a href="{{ route('audit-logs.index') }}"
                    class="text-sm text-gray-400 hover:text-gray-600 transition">
                    ← Kembali
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-400 mb-0.5">Waktu</p>
                    <p class="text-gray-700">{{ $auditLog->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">User</p>
                    <p class="text-gray-700">{{ $auditLog->user_name ?? 'System' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">IP Address</p>
                    <p class="text-gray-700 font-mono">{{ $auditLog->ip_address ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 mb-0.5">User Agent</p>
                    <p class="text-gray-600 text-xs truncate" title="{{ $auditLog->user_agent }}">
                        {{ $auditLog->user_agent ? Str::limit($auditLog->user_agent, 60) : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Diff untuk event updated --}}
        @if($auditLog->event === 'updated' && count($auditLog->diff))
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700 text-sm">Perubahan Data</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Hanya field yang berubah ditampilkan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-3 font-semibold text-gray-600 w-48">Field</th>
                                <th class="text-left px-4 py-3 font-semibold text-gray-600">Sebelum</th>
                                <th class="text-left px-4 py-3 font-semibold text-gray-600">Sesudah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($auditLog->diff as $field => $values)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $field }}</td>
                                    <td class="px-4 py-3">
                                        <span class="text-red-600 bg-red-50 px-2 py-0.5 rounded text-xs font-mono">
                                            {{ is_null($values['old']) ? 'null' : (is_array($values['old']) ? json_encode($values['old']) : $values['old']) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-green-700 bg-green-50 px-2 py-0.5 rounded text-xs font-mono">
                                            {{ is_null($values['new']) ? 'null' : (is_array($values['new']) ? json_encode($values['new']) : $values['new']) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Data Lama (created/deleted/restored) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            @if($auditLog->old_values)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-700 text-sm">
                            Data Sebelum
                            <span class="font-normal text-xs text-red-400 ml-1">(lama)</span>
                        </h3>
                    </div>
                    <div class="p-4">
                        <pre class="text-xs text-gray-600 bg-gray-50 rounded-lg p-3 overflow-x-auto whitespace-pre-wrap">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            @endif

            @if($auditLog->new_values)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-700 text-sm">
                            Data Sesudah
                            <span class="font-normal text-xs text-green-500 ml-1">(baru)</span>
                        </h3>
                    </div>
                    <div class="p-4">
                        <pre class="text-xs text-gray-600 bg-gray-50 rounded-lg p-3 overflow-x-auto whitespace-pre-wrap">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            @endif

        </div>

        {{-- Link ke record asli --}}
        @php
            $recordRoutes = [
                'App\\Models\\OutgoingTransaction' => ['outgoing.show', 'Lihat Transaksi Keluar'],
                'App\\Models\\ReturnTransaction'   => ['returns.show',  'Lihat Pengembalian'],
                'App\\Models\\Customer'            => ['customers.show','Lihat Customer'],
                'App\\Models\\PalletType'          => ['pallet-types.show', 'Lihat Jenis Palet'],
            ];
            $routeInfo = $recordRoutes[$auditLog->auditable_type] ?? null;
        @endphp
        @if($routeInfo && $auditLog->event !== 'deleted')
            @php
                try {
                    $recordUrl = route($routeInfo[0], $auditLog->auditable_id);
                    $recordExists = true;
                } catch (\Exception $e) {
                    $recordExists = false;
                    $recordUrl = '#';
                }
            @endphp
            @if($recordExists)
                <div>
                    <a href="{{ $recordUrl }}"
                        class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline">
                        → {{ $routeInfo[1] }}
                    </a>
                </div>
            @endif
        @endif

    </div>
@endsection
