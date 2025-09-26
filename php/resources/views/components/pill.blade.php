@props(['variant' => 'primary', 'size' => 'default'])

@php
    $variantColours = match ($variant) {
        'success' => 'bg-green-100 text-green-700 ',
        'warning' => 'bg-yellow-100 text-yellow-800 ',
        'error' => 'bg-red-100 text-red-700 ',
        'primary' => 'bg-indigo-100 text-indigo-700 ',
        'info' => 'bg-blue-100 text-blue-700 ',
        'secondary' => 'bg-gray-200 text-gray-600 ',
    };
@endphp

@php
    $size = match ($size) {
        'sm' => 'px-1.5 py-0.5 text-xs',
        'lg' => 'px-3 py-1 text-sm',
        'xl' => 'px-4 py-2 text-base',
        '2xl' => 'px-5 py-2.5 text-lg',
        '3xl' => 'px-6 py-3 text-xl',
        '4xl' => 'px-8 py-4 text-2xl',
        'default' => 'px-2.5 py-0.5 text-xs',
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => 'rounded-full font-medium whitespace-nowrap flex justify-center items-center ' . $variantColours . $size,
    ]) }}>
    {{ $slot }}
</span>
