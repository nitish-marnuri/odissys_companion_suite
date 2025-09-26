@props(['participant', 'from' => null, 'to' => null])

<div {{ $attributes->merge(['class' => 'w-full xl:w-2/3 space-y-12']) }}>
    <div>
        @php
            $scwbs = $participant
                ->scwsQuestionnaires()
                ->where('completed', 1)
                ->whereBetween('created_at', [$from?->startOfMonth(), $to?->endOfMonth() ?? now()->endOfMonth()])
                ->orderBy('created_at')
                ->get();
        @endphp
        <h3 class="font-semibold text-gray-900 mb-4">Stirling Children's Well-being Scale (SCWBS)</h3>
        @if ($scwbs->count() < 2)
            <x-empty>
                <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                    @svg('heroicon-o-cube-transparent', 'size-24 shrink-0 text-indigo-500 mb-4')
                    <p class="text-lg mb-2 font-semibold text-gray-700">Not enough available data</p>
                    <p>A minimum of <span class="font-semibold">2</span> questionnaires (SCWBS) are required to generate
                        this chart.</p>
                </div>
            </x-empty>
        @else
            <x-graphs.scws :questionnaires="$scwbs" />
        @endif
    </div>
    <div>
        @php
            $sdq = $participant->sdqQuestionnaires()->get();
        @endphp
        <h3 class="font-semibold text-gray-900 mb-4 border-t pt-4">Strengths & Difficulties Questionnaire (SDQ)</h3>
        @if ($sdq->count() < 1)
            <x-empty>
                <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                    @svg('heroicon-o-cube-transparent', 'size-24 shrink-0 text-indigo-500 mb-4')
                    <p class="text-lg mb-2 font-semibold text-gray-700">Not enough available data</p>
                    <p>A minimum of <span class="font-semibold">1</span> questionnaire (SDQ) is required to generate this
                        chart.</p>
                </div>
            </x-empty>
        @else
            <div class="grid gap-4">
                <x-graphs.sdq class="mb-4" :questionnaires="$sdq" />
                <div>
                    <h3 class="font-semibold text-gray-900">SDQ Score Breakdown</h3>
                    <x-graphs.sdq-breakdown :questionnaires="$sdq"/>
                    <x-sdq-score-breakdown :sdq="$sdq->last()" :title="$sdq->count() > 1 ? 'Latest scores' : 'Initial scores'" :includeProsocial="true" />
                </div>
            </div>
        @endif
    </div>
    <div>
        @php
            $nmrq = $participant
                ->resilienceQuestionnaires()
                ->whereBetween('created_at', [$from?->startOfMonth(), $to?->endOfMonth() ?? now()->endOfMonth()])
                ->orderBy('created_at')
                ->get();
        @endphp
        <h3 class="font-semibold text-gray-900 mb-4 border-t pt-4">Nicholson McBride Resilience Questionnaire (NMRQ)
        </h3>
        @if ($nmrq->count() < 1)
            <x-empty>
                <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                    @svg('heroicon-o-cube-transparent', 'size-24 shrink-0 text-indigo-500 mb-4')
                    <p class="text-lg mb-2 font-semibold text-gray-700">Not enough available data</p>
                    <p>A minimum of <span class="font-semibold">1</span> questionnaire (NMRQ) is required to generate
                        this chart.</p>
                </div>
            </x-empty>
        @else
            <x-graphs.nmrq :questionnaires="$nmrq" />
        @endif
    </div>
    {{-- <div>
        @php
            $scwbs = $participant
                ->scwsQuestionnaires()
                ->where('completed', 1)
                ->whereBetween('created_at', [$from?->startOfMonth(), $to?->endOfMonth() ?? now()->endOfMonth()])
                ->orderBy('created_at')
                ->get();
        @endphp
        <h3 class="text-sm font-semibold text-gray-900 mb-4">Stirling Children's Well-being Scale (SCWBS)</h3>
        @if ($scwbs->isEmpty())
            <x-alert type="info">No chart data available</x-alert>
        @else
            <x-graphs.scws-apex :participant="$participant" :questionnaires="$scwbs" />
        @endif
    </div> --}}

    @if ($scwbs->isNotEmpty() || $nmrq->isNotEmpty())
        <div
            class="sm:hidden flex justify-center items-center text-gray-600 text-xs border-2 border-gray-300 bg-gray-100 rounded p-2 font-semibold">
            @svg('heroicon-o-arrow-path', 'size-5 shrink-0 mr-2')
            Rotate your device for a better view of the charts
        </div>
    @endif
</div>
