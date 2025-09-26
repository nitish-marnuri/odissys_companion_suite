@props(['sdq', 'title' => 'Score breakdown', 'includeProsocial' => false])

@php
    $scores = $sdq->calculateScores();
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <div class="mt-4 border rounded px-4 py-2">
        @if ($title)
            <p class="font-semibold text-l mb-1">{{ $title }}</p>
        @endif
        @foreach (array_slice($scores, 1, 4) as $key => $value)
            <div class="flex text-sm justify-between items-center border-b border-gray-100 last:border-b-0 py-1 last:pb-0">
                <span class="text-gray-700">{{ $key }}:</span>
                @if ($value <= 3)
                    <x-pill variant="success">{{ $value }}</x-pill>
                @elseif($value <= 5)
                    <x-pill>{{ $value }}</x-pill>
                @else
                    <x-pill variant="error">{{ $value }}</x-pill>
                @endif
            </div>
        @endforeach
        @if ($includeProsocial)
            <div class="flex text-sm justify-between items-center border-b border-gray-100 last:border-b-0 py-1 last:pb-0">
                <span class="text-gray-700">Prosocial:</span>
                @if ($scores['Prosocial'] >= 8)
                    <x-pill variant="success">{{ $scores['Prosocial'] }}</x-pill>
                @elseif($scores['Prosocial'] >= 5)
                    <x-pill>{{ $scores['Prosocial'] }}</x-pill>
                @else
                    <x-pill variant="error">{{ $scores['Prosocial'] }}</x-pill>
                @endif
            </div>
        @endif
    </div>
    <div class="flex justify-end text-xs text-gray-500 mt-2 items-center space-x-2 mr-2">
        <div class="flex justify-center items-center">
            <div class="bg-green-100 size-3 rounded-full shrink-0 aspect-square mr-1"></div>
            Low
        </div>
        <div class="flex justify-center items-center">
            <div class="bg-indigo-100 size-3 rounded-full shrink-0 aspect-square  mr-1"></div>
            Medium
        </div>
        <div class="flex justify-center items-center">
            <div class="bg-red-100 size-3 rounded-full shrink-0 aspect-square  mr-1"></div>
            High
        </div>
    </div>
</div>
