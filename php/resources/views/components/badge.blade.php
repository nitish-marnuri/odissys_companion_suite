@props(['variant' => 'primary'])

@php
    $variantColours = match ($variant) {
        'success' => 'bg-green-100 text-green-700',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'error' => 'bg-red-100 text-red-700',
        'primary' => 'bg-indigo-100 text-indigo-700',
        'info' => 'bg-blue-100 text-blue-700',
        'secondary' => 'bg-gray-200 text-gray-600',
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center shadow-sm rounded-md px-2 py-1 text-xs font-medium ' . $variantColours,
    ]) }}>
    {{ $slot }}
</span>
