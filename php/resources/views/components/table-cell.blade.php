@props(['hideOnMobile' => false, 'mobileOnly' => false, 'desktopOnly' => false, 'right' => false, 'center' => false])

@php
    $classes = 'sm:px-4 py-4 text-sm text-gray-500 break-words max-w-72';

    if ($hideOnMobile) {
        $classes .= ' hidden sm:table-cell';
    } elseif ($mobileOnly) {
        $classes .= ' sm:hidden';
    }

    if ($desktopOnly) {
        $classes .= ' sm:hidden lg:table-cell';
    }

    if ($right) {
        $classes .= ' text-right';
    } elseif ($center) {
        $classes .= ' text-center';
    } else {
        $classes .= ' text-left';
    }
@endphp

<td {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</td>
