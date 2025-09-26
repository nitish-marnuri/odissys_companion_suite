@props(['variant' => 'primary', 'href'])

@php
    $variantColours = match ($variant) {
        'primary' => 'text-white bg-indigo-600 hover:bg-indigo-500 focus-visible:outline-indigo-600',
        'emergency' => 'text-white bg-red-600 hover:bg-red-500 focus-visible:outline-red-600',
    };
@endphp

<a {{ $attributes->merge([
    'class' =>
        'block rounded px-3 py-2 text-center text-sm shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 ' .
        $variantColours,
]) }}
    href="{{ $href }}">
    {{ $slot }}
</a>
