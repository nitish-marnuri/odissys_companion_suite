<x-layout>
    @php
        $mode = 'Create';
        $breadcrumbs = [
            'Reports' => null,
            'Create' => null,
        ];

        if (isset($report)) {
            $mode = 'Edit';
        }

        if (isset($participant) && !isset($report)) {
            $breadcrumbs = [
                $participant->name => route('participants.show', $participant),
                'Reports' => route('participants.show', $participant) . '#reports',
                $mode => null,
            ];
        }

        if (isset($participant) && isset($report)) {
            $breadcrumbs = [
                $participant->name => route('participants.show', $participant),
                'Reports' => route('participants.show', $participant) . '#reports',
                $report->id => route('participants.reports.show', [$participant, $report]),
                $mode => null,
            ];
        }
    @endphp

    <x-breadcrumbs :breadcrumbs="$breadcrumbs" />

    <x-container>
        @if ($subscribed || !Auth::user()->is_staff)
            <div class="w-full sm:w-2/3 xl:w-1/3 mt-8">
                <x-heading class="mt-6 mb-6" title="{{ $mode }} report" />

                <x-errors class="mt-6" />

                <form class="mt-6" method="POST"
                    action="{{ isset($report)
                        ? route('participants.reports.update', compact('participant', 'report'))
                        : route('participants.reports.store', $participant) }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($report) ? 'PATCH' : 'POST')

                    <x-input name="School" :readonly="true" class="mb-4 w-full sm:w-72" :value="$participant->school->name" />
                    <x-input name="Participant" :readonly="true" class="mb-4 w-full sm:w-72" :value="$participant->name" />
                    @php
                        $periodFrom = isset($report) ? $report->period_from : now()->subMonths(12);
                        $periodTo = isset($report) ? $report->period_to : now();
                    @endphp

                    <div class="flex space-x-2 mt-4">
                        <x-select class="w-32" name="period_from_month" :value="$periodFrom->month" label="Month from"
                            :data="$months" required emit="periodChanged" />
                        <x-select class="w-32" name="period_from_year" :value="$periodFrom->year" label="Year from"
                            :data="$years" required emit="periodChanged" />
                    </div>

                    <div class="flex space-x-2 mt-4">
                        <x-select class="w-32" name="period_to_month" :value="$periodTo->month" label="Month to"
                            :data="$months" required emit="periodChanged" />
                        <x-select class="w-32" name="period_to_year" :value="$periodTo->year" label="Year to"
                            :data="$years" required emit="periodChanged" />
                    </div>

                    <x-textarea rows="5" name="comments" :value="isset($report) ? $report->comments : ''" required class="mt-4" />

                    <div class="mt-8 flex justify-between items-center">
                        @if ($mode === 'Edit')
                            <x-button-link variant="secondary" size="md" :href="route('participants.reports.show', [$participant, $report])">
                                Cancel
                            </x-button-link>
                        @else
                            <x-button-link variant="secondary" size="md" :href="route('participants.show', $participant) . '#reports'">
                                Cancel
                            </x-button-link>
                        @endif
                        <x-button size="md" x-bind:disabled="buttonDisabled"
                            x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                    </div>
                </form>
            </div>
        @else
            <div class="mt-8 w-full">
                <x-subscription-required type="report" />
            </div>
        @endif
    </x-container>
</x-layout>
