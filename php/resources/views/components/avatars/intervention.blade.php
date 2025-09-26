@props(['intervention', 'ring' => false])

<div {{ $attributes->merge(['class' => 'shrink-0']) }}>
    @if ($intervention->logo)
        <img src="{{ '/storage/' . $intervention->logo }}"
            class="{{ 'mx-auto flex justify-center items-center size-12 aspect-square rounded-full ' .($ring ? 'border-2 border-gray-200' : '')}}" />
    @else
        <div
            class="{{ 'mx-auto flex font-light justify-center items-center size-12 aspect-square rounded-full bg-yellow-500 text-white text-xl ' .($ring ? 'border-2 border-gray-200' : '')}}">
            {{ $intervention->initials() }}
        </div>
    @endif
</div>
