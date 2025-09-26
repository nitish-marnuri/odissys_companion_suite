@props(['school', 'ring' => false])

<div {{ $attributes->merge(['class' => 'shrink-0']) }}>
    @if ($school->logo)
        <img src="{{ '/storage/' . $school->logo }}"
            class="{{ 'mx-auto flex justify-center items-center size-12 aspect-square rounded-full ' .($ring ? 'border-2 border-gray-200' : '')}}" />
    @else
        <div
            class="{{ 'mx-auto flex font-light justify-center items-center size-12 aspect-square rounded-full bg-indigo-600 text-white text-xl ' .($ring ? 'border-2 border-gray-200' : '')}}">
            {{ $school->initials() }}
        </div>
    @endif
</div>
