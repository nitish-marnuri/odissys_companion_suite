@props(['variant' => 'primary', 'href' => false, 'size' => 'default', 'disabled' => false])

@php
    $variantColours = match ($variant) {
        'primary' => 'visited:text-white text-white bg-indigo-600 hover:bg-indigo-500 focus-visible:outline-indigo-600 ',
        'secondary' => 'visited:text-gray-800 text-gray-800 bg-gray-100 hover:bg-gray-200 ',
        'emergency' => 'text-white bg-red-600 hover:bg-red-500 focus-visible:outline-red-600',
        'outline' => 'visited:text-gray-800 text-gray-800 hover:bg-gray-100 border border-gray-400 ',
        'disabled' => 'visited:text-gray-400 text-gray-400 bg-gray-100 border border-gray-400 hover:cursor-not-allowed ',
    };
@endphp

@php
    $sizeClasses = match ($size) {
        'xs' => 'py-1 px-3 text-sm',
        'small' => 'py-2 px-4 text-sm',
        'md' => 'py-2 px-4 text-base',
        'lg' => 'py-3 px-6 text-lg',
        'default' => 'py-2 px-4 text-sm',
    };
@endphp

@php
    $element = $href ? 'a' : 'div';
@endphp

<{{ $element }} {{ $attributes->merge([
    'class' => 'block rounded transition-colors duration-75 ' . $variantColours . $sizeClasses,
]) }}
    href="{{ $href }}">
    {{ $slot }}
</{{ $element }}>
