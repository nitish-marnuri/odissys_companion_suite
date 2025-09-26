@props(['sdq', 'type' => 'total', 'breakdown' => true, 'includeDate' => false])

@php
    $scores = $sdq->calculateScores();

    if ($type == 'total') {
        $score = $scores['Total'];
    } else {
        $score = $scores['Prosocial'];
    }
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    @if ($includeDate)
        <p class="text-sm text-gray-500 mb-2">
            {{ $sdq->created_at->diffForHumans() }}
        </p>
    @endif
    <p class="text-2xl font-bold">{{ $score }}</p>
    @if ($type == 'total')
        <div>
            @if ($score <= 13)
                <p class="font-semibold mb-2 text-l">Normal or low levels of difficulties</p>
                <p class="text-sm text-gray-700">This score indicates normal or low levels of difficulties.</p>
                <p class="text-sm text-gray-700">They are likely to have few behavioural or emotional problems.</p>
            @elseif($score <= 16)
                <p class="font-semibold mb-2 text-l">Borderline difficulties</p>
                <p class="text-sm text-gray-700">This score indicates borderline difficulties.</p>
                <p class="text-sm text-gray-700">There may be some behavioural or emotional challenges, but they might not be significant enough to
                    require immediate intervention.</p>
            @else
                <p class="font-semibold mb-2 text-l">Clinical levels of difficulties</p>
                <p class="text-sm text-gray-700">This score indicates likely clinical levels of difficulties.</p>
                <p class="text-sm text-gray-700">They are experiencing significant emotional, behavioural, or social challenges and may benefit
                    from professional help.</p>
            @endif
        </div>
        <p class="flex items-center text-xs mt-2 -ml-1">
            @svg('heroicon-o-information-circle', ['class' => 'size-5 shrink-0 text-gray-400 mr-1'])
            <span class="text-gray-500">Typical score: 8-12</span>
        </p>
        @if ($breakdown)
            <x-sdq-score-breakdown :sdq="$sdq" />
        @endif
    @else
        <div>
            @if ($score <= 4)
                <p class="font-semibold mb-2 text-l">Poor</p>
                <p class="text-sm text-gray-700">This score indicates poor prosocial behaviour.</p>
                <p class="text-sm text-gray-700">They may struggle to relate to others or show kindness, which could be a red flag for
                    social or emotional difficulties.</p>
            @elseif($score <= 7)
                <p class="font-semibold mb-2 text-l">Borderline</p>
                <p class="text-sm text-gray-700">They displays some prosocial behaviour but may have areas to
                    work on, such as empathy or cooperation.</p>
            @else
                <p class="font-semibold mb-2 text-l">Healthy</p>
                <p class="text-sm text-gray-700">This score indicates healthy prosocial behaviour (they are likely empathetic,
                    kind, and helpful).</p>
            @endif
        </div>
        <p class="flex items-center text-xs mt-2 -ml-1">
            @svg('heroicon-o-information-circle', ['class' => 'size-5 shrink-0 text-gray-400 mr-1'])
            <span class="text-gray-500">Typical score: 7-8</span>
        </p>
    @endif
</div>
