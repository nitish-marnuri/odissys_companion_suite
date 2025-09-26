@props(['user', 'ring' => false, 'size' => 'md'])

@php
    $size = match ($size) {
        'sm' => 'size-6 text-xs ',
        'md' => 'size-12 text-xl ',
    };
@endphp

<div {{ $attributes->merge(['class' => 'shrink-0']) }}>
    @if ($user->avatar)
        <img src="{{ '/storage/' . $user->avatar }}"
            class="{{ 'mx-auto flex justify-center items-center aspect-square rounded-full '. $size .($ring ? 'border-2 border-gray-200' : '')}}" />
    @else
        <div
            class="{{ 'mx-auto flex font-light justify-center items-center aspect-square rounded-full bg-teal-400 text-white '. $size .($ring ? 'border-2 border-gray-200' : '')}}">
            {{ $user->initials() }}
        </div>
    @endif
</div>
