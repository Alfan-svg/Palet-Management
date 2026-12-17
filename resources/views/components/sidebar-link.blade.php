@props(['route', 'icon' => 'circle'])

@php
    $isActive = request()->routeIs($route) || request()->routeIs($route . '.*');
@endphp

<a href="{{ route($route) }}"
    class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors duration-150
           {{ $isActive
               ? 'bg-blue-600 text-white'
               : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">

    {{-- Icon --}}
    <span class="flex-shrink-0 w-5 h-5">
        @include('components.icons.' . $icon)
    </span>

    <span>{{ $slot }}</span>
</a>
