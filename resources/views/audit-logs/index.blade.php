@extends('layouts.app')

@section('title', 'Audit Log')
@section('page-title', 'Audit Log')
@section('breadcrumb')
    Administrasi &rsaquo; Audit Log
@endsection

@section('content')

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('audit-logs.index') }}">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">

                {{-- Event --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Event</label>
                    <select name="event" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua</option>
                        <option value="created"  {{ request('event') === 'created'  ? 'selected' : '' }}>Dibuat</option>
                        <option value="updated"  {{ request('event') === 'updated'  ? 'selected' : '' }}>Diperbarui</option>
                        <option value="deleted"  {{ request('event') === 'deleted'  ? 'selected' : '' }}>Dihapus</option>
                        <option value="restored" {{ request('event') === 'restored' ? 'selected' : '' }}>Dipulihkan</option>
                    </select>
                </div>

                {{-- Model --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Modul</label>
                    <select name="model" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua</option>
                        @foreach($modelTypes as $class => $label)
                            <option value="{{ $class }}" {{ request('model') === $class ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- User --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">User</label>
                    <select name="user" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ request('user') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal dari --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                {{-- Tanggal sampai --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['event','model','user','date_from','date_to']))
                        <a href="{{ route('audit-logs.index') }}"
                            class="flex-1 px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg border border-gray-200 hover:bg-gray-50 transition text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Info --}}
    <div class="mb-3 text-sm text-gray-500">
        Total <strong class="text-gray-800">{{ $logs->total() }}</strong> entri log
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Waktu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Event</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Modul</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden lg:table-cell">ID Record</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">User</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden md:table-cell">IP Address</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :color="$log->event_color">
                                    {{ $log->event_label }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $log->model_label }}</td>
                            <td class="px-4 py-3 text-gray-400 font-mono text-xs hidden lg:table-cell">
                                #{{ $log->auditable_id }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-blue-400 flex items-center justify-center text-white text-xs flex-shrink-0">
                                        {{ strtoupper(substr($log->user_name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="text-gray-700 text-xs">{{ $log->user_name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-400 hidden md:table-cell font-mono">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('audit-logs.show', $log) }}"
                                    class="text-xs text-blue-600 hover:underline">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                                Belum ada entri audit log.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

@endsection
