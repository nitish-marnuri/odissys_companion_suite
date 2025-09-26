@props(['hideOnMobile' => false, 'mobileOnly' => false])

@php
    $classes = 'font-normal';

    if ($hideOnMobile) {
        $classes .= ' hidden sm:block';
    } elseif ($mobileOnly) {
        $classes .= ' sm:hidden';
    }
@endphp

<dl {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</dl>
