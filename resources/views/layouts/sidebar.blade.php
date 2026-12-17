{{-- Sidebar --}}
<aside id="sidebar"
    class="w-64 bg-gray-900 text-white flex flex-col flex-shrink-0 transition-all duration-300">

    {{-- Brand --}}
    <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-700">
        <div class="w-9 h-9 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
        <div class="leading-tight">
            <p class="text-sm font-bold">Pallet Mgmt</p>
            <p class="text-xs text-gray-400">System</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 text-sm">

        {{-- Dashboard --}}
        <x-sidebar-link route="dashboard" icon="home">
            Dashboard
        </x-sidebar-link>

        {{-- Master Data --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Master Data</p>

        <x-sidebar-link route="customers.index" icon="users">
            Customer
        </x-sidebar-link>

        <x-sidebar-link route="pallet-types.index" icon="cube">
            Jenis Palet
        </x-sidebar-link>

        {{-- Transaksi --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaksi</p>

        <x-sidebar-link route="outgoing.index" icon="arrow-up-tray">
            Palet Keluar
        </x-sidebar-link>

        <x-sidebar-link route="returns.index" icon="arrow-down-tray">
            Palet Kembali
        </x-sidebar-link>

        {{-- Monitoring --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Monitoring</p>

        <x-sidebar-link route="balance.index" icon="chart-bar">
            Saldo Customer
        </x-sidebar-link>

        <x-sidebar-link route="history.index" icon="clock">
            Riwayat Transaksi
        </x-sidebar-link>

        {{-- Laporan --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan</p>

        <x-sidebar-link route="reports.index" icon="document-chart-bar">
            Laporan
        </x-sidebar-link>

        {{-- Admin only --}}
        @if(auth()->user()->isAdmin())
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administrasi</p>

            <x-sidebar-link route="users.index" icon="user-group">
                Manajemen User
            </x-sidebar-link>

            <x-sidebar-link route="audit-logs.index" icon="document-chart-bar">
                Audit Log
            </x-sidebar-link>
        @elseif(auth()->user()->isSupervisor())
            <p class="px-3 pt-4 pb-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administrasi</p>

            <x-sidebar-link route="audit-logs.index" icon="document-chart-bar">
                Audit Log
            </x-sidebar-link>
        @endif

    </nav>

    {{-- User info di bawah --}}
    <div class="border-t border-gray-700 px-4 py-3">
        <p class="text-xs text-gray-400 truncate">{{ auth()->user()->name }}</p>
        <p class="text-xs text-blue-400">{{ auth()->user()->role_label }}</p>
    </div>
</aside>
