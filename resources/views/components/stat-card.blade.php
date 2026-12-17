@props(['label', 'value', 'color' => 'blue', 'icon' => null])

@php
$colors = [
    'blue'   => 'bg-blue-50 text-blue-600 border-blue-100',
    'green'  => 'bg-green-50 text-green-600 border-green-100',
    'yellow' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
    'red'    => 'bg-red-50 text-red-600 border-red-100',
    'purple' => 'bg-purple-50 text-purple-600 border-purple-100',
    'gray'   => 'bg-gray-50 text-gray-600 border-gray-100',
];
$colorClass = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
    @if($icon)
        <div class="w-12 h-12 rounded-xl {{ $colorClass }} flex items-center justify-center flex-shrink-0">
            <span class="w-6 h-6">{{ $icon }}</span>
        </div>
    @endif
    <div>
        <p class="text-sm text-gray-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-gray-800 mt-0.5">{{ $value }}</p>
    </div>
</div>
