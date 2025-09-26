@props(['label' => null, 'sortable' => false, 'hideOnMobile' => false, 'mobileOnly' => false, 'desktopOnly' => false, 'right' => false, 'center' => false, 'wide' => false])

@php
    $classes = 'sm:px-4 py-3.5 text-sm font-semibold text-gray-900';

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

    if ($wide) {
        $classes .= ' w-1/2';
    }
@endphp

<th scope="col" class="{{ $classes }}">
    {{ $label }}

    @if ($sortable)
        <div class="{{ 'flex items-center '.($center ? 'justify-center' : '') }}">
            {{ $slot }}
            @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
        </div>
    @endif
</th>
