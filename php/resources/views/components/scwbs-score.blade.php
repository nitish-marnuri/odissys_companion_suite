@props(['score', 'previousScore' => null, 'sdss' => null])

@php
    $stats = config('questionnaires.scws.stats');
    $diff = abs($previousScore - $score);
    $increase = $score > $previousScore;
@endphp

<div>
    <div class="flex items-center">
        <p class="text-2xl font-bold">{{ $score }}</p>
        @if ($previousScore)
            @if ($increase)
                @svg('heroicon-o-arrow-up', ['class' => 'text-green-500 size-5 ml-1']) <p class="ml-1 text-gray-500">+{{ $diff }}</p>
            @elseif (!$increase && $diff > 0)
                @svg('heroicon-o-arrow-down', ['class' => 'text-red-500 size-5 ml-1']) <p class="ml-1 text-gray-500">-{{ $diff }}</p>
            @endif
        @endif
    </div>
    <div>
        @if ($previousScore)
            <p class="text-sm text-gray-700">
                @if ($increase)
                    An increased score from the previous questionnaire.
                @elseif (!$increase && $diff > 0)
                    A decreased score from the previous questionnaire.
                @else
                    A consistent score from the previous questionnaire.
                @endif
            </p>
        @endif
        <p class="flex items-center text-xs mt-2 -ml-1">
            @svg('heroicon-o-information-circle', ['class' => 'size-5 shrink-0 text-gray-400 mr-1'])
            <span class="text-gray-500">National average score: {{ $stats['avg'] }}</span>
        </p>
    </div>
    @if ($sdss)
        <div class="border rounded mt-4 px-4 py-2">
            <div class="flex items-center mb-2">
                @svg('heroicon-o-exclamation-triangle', ['class' => 'text-amber-500 size-6 mr-1'])
                <p class="font-semibold text-l">Social desirability</p>
            </div>
            <p>This is observed when participants provide answers they believe give a
                desirable result.
            </p>
            <p>As such their scores on the wellbeing scale should be treated with caution.</p>
        </div>
    @endif
</div>
