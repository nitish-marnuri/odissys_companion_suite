<x-layout>

    @php
        $breadcrumbs = [
            'Schools' => route('schools.index'),
            $school->name => route('schools.show', $school),
            'Reports' => null,
            $report->id => null,
            'Draft' => null,
        ];
        $completedCount = 0;
        $totalParticipants = $report->participants->count();
    @endphp
    <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

    <x-container>
        <div class="w-full xl:w-1/2">
            <x-heading class="mb-8" title="Draft report" />
            <x-errors class="mb-8" />
            @if (session()->pull('schools.reports.updated'))
                <x-alert class="mb-8" type="success">Report saved!</x-alert>
            @endif

            @if (session()->pull('schools.reports.saved'))
                <x-alert type="success">Report updated successfully!</x-alert>
            @endif

            <div class="text-gray-500 font-light"><span class="font-semibold text-gray-900">School:</span>
                {{ $school->name }}</div>
            <div class="text-gray-500 font-light"><span class="font-semibold text-gray-900">Period:</span>
                {{ $report->period }}</div>
            <div class="text-gray-500 font-light"><span class="font-semibold text-gray-900">Participants:
                </span>{{ $totalParticipants }}</div>
            <div class="mt-4 flex justify-end">
                <x-button-link target="_BLANK" lass="text-center" href="{{ route('schools.reports.show', [$school, $report]) }}"
                    variant="secondary" size="md">Preview report</x-button-link>
            </div>
            <form class="mt-6" method="POST" action="{{ route('schools.reports.update', [$school, $report]) }}"
                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                @csrf
                @method('PATCH')

                <div class="space-y-4 border-t-4 border-indigo-600 pt-4">
                    @foreach ($report->participants as $participant)
                        <div class="pt-2 pb-4 border-b-8 border-indigo-300" x-data="{ hasSummary: '{{ $participant->summary }}' !== '', hasRecommendation: '{{ $participant->recommendation }}' !== '', hasEngagementRating: '{{ $participant->engagement_rating }}' !== '', hasImpactRating: '{{ $participant->impact_rating }}' !== '' }">
                            <div class="flex items-center">
                                <h3 class="text-lg font-semibold mr-2">Participant {{ $loop->iteration }}</h3>

                                <x-badge variant="success" x-cloak style="display: none"
                                    x-show="hasSummary && hasRecommendation && hasEngagementRating && hasImpactRating">
                                    @svg('heroicon-o-check', ['class' => 'size-4 mr-1 -ml-1'])
                                    Completed
                                </x-badge>

                                <x-badge variant="warning"
                                    x-show="hasSummary == false || hasRecommendation == false || hasEngagementRating == false || hasImpactRating == false ">
                                    @svg('heroicon-o-x-mark', ['class' => 'size-4 mr-1 -ml-1'])
                                    Incomplete
                                </x-badge>

                            </div>
                            <div class="pt-4 flex flex-wrap">
                                <input type="hidden" name="participants[{{ $loop->iteration }}][id]"
                                    value="{{ $participant->id }}" />
                                <x-input class="mr-4 mb-4" readonly no-icon
                                    name="participants[{{ $loop->iteration }}][name]" label="Name"
                                    value="{!! $participant->participant->name !!}" />
                                <x-input class="w-24 sm:mr-4 mb-4" readonly no-icon
                                    name="participants[{{ $loop->iteration }}][session_count]" label="Sessions"
                                    value="{{ $participant->session_count }}" />
                                <x-input class="w-full sm:w-72 lg:w-96 mb-4"
                                    name="participants[{{ $loop->iteration }}][focus]" label="Focus"
                                    value="{{ $participant->focus }}" />
                            </div>
                            <x-textarea class="mb-4 sm:mr-4" name="participants[{{ $loop->iteration }}][summary]"
                                label="Feedback summary" value="{!! $participant->summary !!}"
                                x-on:input="hasSummary = $event.target.value !== ''" />
                            <div class="flex flex-wrap">
                                <x-select class="w-full sm:w-72 lg:w-96 sm:mr-4 mb-4"
                                    name="participants[{{ $loop->iteration }}][recommendation]" label="Recommendation"
                                    value="{{ $participant->recommendation }}" default="Please select a recommendation"
                                    :data="[
                                        'Continue fortnightly' => 'Continue fortnightly',
                                        'Monthly check-in' => 'Monthly check-in',
                                        'Self regulate' => 'Self regulate',
                                    ]" x-on:input="hasRecommendation = $event.target.value !== ''" />
                                @php
                                    $ratings = [
                                        '2' => 'Very positive',
                                        '1' => 'Positive',
                                        '0' => 'Neutral',
                                        '-1' => 'Negative',
                                        '-2' => 'Very negative',
                                    ];
                                @endphp
                                <x-select class="w-40 mr-4 mb-4"
                                    name="participants[{{ $loop->iteration }}][engagement_rating]" label="Engagement"
                                    :value="isset($participant->engagement_rating)
                                        ? $participant->engagement_rating
                                        : ''" default="Please select..." :data="$ratings"
                                    x-on:input="hasEngagementRating = $event.target.value !== ''" />
                                <x-select class="w-40 mb-4" name="participants[{{ $loop->iteration }}][impact_rating]"
                                    label="Impact" :value="isset($participant->impact_rating) ? $participant->impact_rating : ''" default="Please select..." :data="$ratings"
                                    x-on:input="hasImpactRating = $event.target.value !== ''" />
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 sm:flex justify-between items-center">
                    <div>
                        <p class="text-sm">This report is currently a draft and can be saved as many times as
                            required.</p>
                        <p class="text-sm mt-1">You may preview the report at any time.</p>
                    </div>
                    <x-button-link target="_BLANK" href="{{ route('schools.reports.show', [$school, $report]) }}"
                        class="mt-2 sm:mt-0 text-center" variant="secondary" size="md">Preview
                        report</x-button-link>
                </div>

                <div class="border-2 border-pink-600 rounded px-4 mt-8">
                    <p class="text-pink-600 text-sm mt-4">Only check this box when you are happy that each participant's feedback is
                        complete.</p>
                    <p class="text-pink-600 text-sm mt-1">Once submitted, no further changes can be made.</p>

                    <x-checkbox name="completed" label="Publish report" :checked="isset($report) ? $report->completed : 0" />
                </div>
                <div class="mt-12 flex justify-between">
                    <x-button-link variant="secondary" size="md"
                        href="{{ route('schools.show', $school) }}#reports">
                        Back
                    </x-button-link>
                    <x-button size="md" x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Save'">Save</x-button>
                </div>
            </form>
        </div>
    </x-container>

</x-layout>
