@props(['participant', 'ring' => false, 'size' => 'md'])

@php
    $size = match ($size) {
        'sm' => 'size-6 text-xs ',
        'md' => 'size-12 text-xl ',
    };
@endphp

<div {{ $attributes->merge(['class' => 'shrink-0']) }}>
    <div
        class="{{ 'mx-auto flex font-light justify-center items-center size-12 aspect-square rounded-full bg-pink-600 text-white text-xl '. $size .($ring ? 'border-2 border-gray-200' : '')}}">
        {{ $participant->initials() }}
    </div>
</div>
