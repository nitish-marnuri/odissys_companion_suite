@props(['label' => false, 'icon' => false, 'wide' => false, 'href' => false])

<div {{ $attributes->merge(['class' => 'sm:grid sm:grid-cols-3 sm:gap-4 py-4']) }}>
    <dt class="sm:text-sm/6 font-medium text-gray-900 flex justify-start items-start {{ $wide ? 'sm:col-span-2' : 'sm:col-span-1' }}">
        @if ($icon)
            @svg('heroicon-o-'.$icon, ['class' => 'size-5 shrink-0 mr-1'])
        @endif

        @if ($label)
            @if ($href)
                <x-link href="{{ $href }}">{!! html_entity_decode($label) !!}</x-link>
            @else
                <span class="font-semibold">{!! html_entity_decode($label) !!}</span>
            @endif
        @endif
        {{ $altLabel ?? '' }}
    </dt>
    <dd class="mt-1 text-sm/6 text-gray-700 sm:mt-0 content-center {{ $wide ? 'sm:col-span-1' : 'sm:col-span-2' }}">
        {{ $slot }}
    </dd>
</div>
