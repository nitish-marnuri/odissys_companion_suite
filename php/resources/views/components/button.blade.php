@props(['variant' => 'primary', 'size' => 'default'])

@php
    $variantColours = match ($variant) {
        'primary' => 'text-white bg-indigo-600 hover:bg-indigo-500 focus-visible:outline-indigo-600',
        'secondary' => 'text-gray-700 bg-gray-100 hover:bg-gray-200',
        'outline' => 'visited:text-gray-800 text-gray-800 hover:bg-gray-100 border border-gray-400 ',
        'emergency' => 'text-white bg-red-600 hover:bg-red-500 focus-visible:outline-red-600',
    };
@endphp

@php
    $sizeClasses = match ($size) {
        'xs' => 'py-1 px-3 text-sm',
        'small' => 'py-1 px-4 text-sm',
        'md' => 'py-2 px-4 text-base',
        'default' => 'px-3 py-2 text-sm',
    };
@endphp

<button
    {{ $attributes->merge([
        'class' => "block rounded text-center shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 {$variantColours} {$sizeClasses}",
    ]) }}>
    {{ $slot }}
</button>
