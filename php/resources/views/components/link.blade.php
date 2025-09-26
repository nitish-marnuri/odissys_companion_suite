@props(['variant' => 'regular', 'href'])

@php
    $classes = [
        'small' => 'text-sm',
        'regular' => '',
        'large' => 'font-semibold tracking-wider',
    ][$variant];
@endphp

<a {{ $attributes->merge(['class' => 'text-blue-700 hover:text-blue-900 visited:text-blue-700 ' . $classes]) }} href="{{ $href }}">
    {{ $slot }}
</a>
