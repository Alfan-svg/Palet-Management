{{-- Topbar --}}
<header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0">

    {{-- Page Title --}}
    <div>
        <h1 class="text-base font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
        @hasSection('breadcrumb')
            <nav class="text-xs text-gray-400 mt-0.5">
                @yield('breadcrumb')
            </nav>
        @endif
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-4">

        {{-- Tanggal --}}
        <span class="hidden sm:block text-xs text-gray-400">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </span>

        {{-- User Dropdown --}}
        <div class="relative" id="user-menu-wrapper">
            <button onclick="toggleUserMenu()"
                class="flex items-center gap-2 text-sm text-gray-700 hover:text-gray-900 focus:outline-none">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold text-xs">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <span class="hidden sm:block font-medium">{{ auth()->user()->name }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {{-- Dropdown --}}
            <div id="user-menu"
                class="hidden absolute right-0 mt-2 w-44 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-30 text-sm">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="font-medium text-gray-700 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">{{ auth()->user()->role_label }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    function toggleUserMenu() {
        document.getElementById('user-menu').classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('user-menu-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('user-menu').classList.add('hidden');
        }
    });
</script>
