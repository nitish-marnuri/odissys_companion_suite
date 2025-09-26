@props(['participant' => false])

@php
    $options = [
        'SCWBS' => route('scws-questionnaires.create', $participant ? ['participant' => $participant] : null),
        'SDQ' => route('sdq-questionnaires.create', $participant ? ['participant' => $participant] : null),
        'NMRQ' => route('resilience-questionnaires.create', $participant ? ['participant' => $participant] : null),
        'Feedback' => route('participant-feedback.create', $participant ? ['participant' => $participant] : null),
    ];
@endphp

<div x-data="{ open: false }">
    <x-button @click="open = ! open" @click.away="{{ 'open' }} = false">
        <div class="flex items-center space-x-2">
            <span>Create new</span>
            <span :class="open ? 'rotate-180' : 'rotate-0'">@svg('heroicon-o-chevron-down', 'size-5 shrink-0')</span>
        </div>
    </x-button>
    <div x-show="open" style="display:none;" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-50 mt-1 text-left origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none"
        role="menu" aria-orientation="vertical" tabindex="-1">
        @foreach ($options as $key => $value)
            <a href="{{ $value }}"
                class="block whitespace-nowrap px-3 py-1 text-sm/6 text-gray-900 hover:bg-indigo-100" role="menuitem"
                tabindex="-1">{{ $key }}</a>
        @endforeach
    </div>
</div>
