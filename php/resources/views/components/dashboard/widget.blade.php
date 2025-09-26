@props([
    'variant' => 0,
    'title',
    'totalValue' => 0,
    'recentValue' => 0,
    'recentText' => 'Last 30 days',
    'resource' => 'users',
])

@php
    $colours = [
        'bg-indigo-600 border-indigo-600',
        'bg-teal-400 border-teal-400',
        'bg-gray-700 border-gray-700',
        'bg-pink-600 border-pink-600',
        'bg-yellow-500 border-yellow-500',
    ];
@endphp

<a href="{{ route($resource . '.index') }}">
    <li
        class="overflow-hidden rounded-lg shadow-lg border-2 hover:scale-95 hover:shadow-xl transition-all {{ $colours[$variant] }}">
        <div class="pt-2 px-2 lg:px-4 lg:pt-4 lg:pb-2 {{ $colours[$variant] }}">
            <div class="text-sm lg:text-lg font-light text-white">{{ $title }}</div>
        </div>
        <div class="pb-2 px-2 lg:pb-4 lg:px-4  {{ $colours[$variant] }}">
            <span
                class="text-white text-3xl lg:text-4xl font-light mr-3">{{ preg_replace('/\.0/', '', (string) Number::abbreviate($totalValue, precision: 1)) }}</span>
            <div class="hidden lg:mt-2 text-white sm:flex items-center text-xs font-light">
                <span class="truncate mr-2">{{ $recentText }}:</span>
                <span class="font-semibold text-sm">{{ Number::abbreviate($recentValue) }}</span>
            </div>
        </div>
    </li>
</a>
