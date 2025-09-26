<x-layout>
    @php
        $breadcrumbs = [
            'Schools' => route('schools.index'),
            $report->school->name => route('schools.show', $report->school),
            'Reports' => null,
            $report->id => null,
        ];
    @endphp
    <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

    <x-container>
        <div class="w-full">
            @if (!$report->completed)
                <div class="border-4 border-pink-600 rounded-lg p-4 mb-8 text-center">
                    <p class="text-4xl text-pink-600 font-semibold">DRAFT</p>
                </div>
            @endif

            @if (session()->pull('schools.reports.sent'))
                <x-alert class="mb-8" type="success">A notification email has been sent to all staff assigned to this school.</x-alert>
            @endif

            <x-heading class="mb-4 font-semibold" title="{{ $report->period }}" />

            <x-heading class="mb-4" title="Participants" />
            <x-tables.term-report :report="$report" />
        </div>

        <div class="mt-12 text-sm">
            <x-heading class="mb-4" title="Perceived engagement & impact rating" />
            <p class="text-sm text-gray-500 mb-2">Practitioners are asked to rate the perceived engagement and the
                impact of the
                intervention on the participant's
                well-being and mental health using the following scale:</p>
            <ul class="space-y-2 text-gray-500">
                <li class="ml-4 flex items-center">
                    <x-pill variant="success" class="size-6 mr-2">
                        +2
                    </x-pill>Very positive
                </li>
                <li class="ml-4 flex items-center">
                    <x-pill variant="secondary" class="size-6 mr-2">
                        0
                    </x-pill>Neutral
                </li>
                <li class="ml-4 flex items-center">
                    <x-pill variant="error" class="size-6 mr-2">
                        -2
                    </x-pill>Very negative
                </li>
            </ul>
        </div>

        <x-heading class="mt-12 mb-4" title="Individual reports" />
        <div class="w-full text-gray-500 text-sm space-y-1">
            <p>
                Detailed reports for participants are available upon request.
            </p>
            <p>This approach ensures efficiency by providing up-to-date reports and data tailored to the specific
                purpose required.
            </p>
            <p>
                Please contact your practitioners for more information.
            </p>
        </div>
        @if ($report->completed)
            <div class="flex justify-between items-center mt-8">
                <x-button-link class="mt-4" href="{{ route('schools.show', $report->school) }}#reports"
                    variant="secondary" size="md">Back</x-button-link>
            </div>
        @else
            <div class="flex justify-between items-center mt-8">
                <x-button-link class="mt-4" href="{{ route('schools.reports.edit', [$report->school, $report]) }}"
                    variant="secondary" size="md">Back</x-button-link>
            </div>
        @endif
    </x-container>
</x-layout>
