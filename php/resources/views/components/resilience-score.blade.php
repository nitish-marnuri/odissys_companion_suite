@props(['score'])

@php
    $outcomes = config('questionnaires.resilience.outcomes');
@endphp

<div>
    <p class="text-2xl font-bold">{{ $score }}</p>
    <div>
        @if ($score <= 37)
            <p class="font-semibold mb-2 text-l">A developing level of resilience</p>
            <p class="text-sm text-gray-700">{{ $outcomes['developing'] }}</p>
        @elseif($score <= 43)
            <p class="font-semibold mb-2 text-l">An established level of resilience</p>
            <p class="text-sm text-gray-700">{{ $outcomes['established'] }} </p>
        @elseif ($score <= 48)
            <p class="font-semibold mb-2 text-l">A strong level of resilience</p>
            <p class="text-sm text-gray-700">{{ $outcomes['strong'] }}</p>
        @else
            <p class="font-semibold mb-2 text-l">An exceptional level of resilience</p>
            <p class="text-sm text-gray-700">{{ $outcomes['exceptional'] }}</p>
        @endif
    </div>
</div>
