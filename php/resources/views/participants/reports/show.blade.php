<x-layout>
    @can('view', $participant)
        <x-breadcrumbs class="mb-4" :breadcrumbs="[
            $participant->name => route('participants.show', $participant),
            'Reports' => route('participants.show', $participant) . '#reports',
            $report->id => null,
        ]" />
    @endcan

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">
            @if (session()->pull('reports.created'))
                <x-alert class="mb-6" type="success">Report created!</x-alert>
            @endif

            @if (session()->pull('reports.updated'))
                <x-alert class="mb-6" type="success">Report updated!</x-alert>
            @endif
            <div class="flex flex-col sm:flex-row justfy-start sm:justify-between sm:items-center mb-6">
                <x-heading title="Report" />
            </div>

            <x-list class="mt-6">
                <x-list-item label="Period">
                    <p class="font-semibold">{{ $report->period }}</p>
                </x-list-item>

                <x-list-item label="Comments">
                    {!! html_entity_decode($report->comments) !!}
                </x-list-item>

                <x-list-item label="Participant">
                    <x-link :href="route('participants.show', $participant)">{{ $participant->name }}</x-link>
                </x-list-item>

                <x-list-item label="School">
                    <x-link :href="route('schools.show', $participant->school)">{{ $participant->school->name }}</x-link>
                </x-list-item>

                <x-list-item label="Created by">
                    <x-link :href="route('users.show', $report->createdBy)">{{ $report->createdBy->name }}</x-link>
                </x-list-item>

                <x-list-item label="Created at">
                    {{ $report->created_at->toRfc7231String() }}
                </x-list-item>

                <x-list-item label="Last updated">
                    {{ $report->updated_at->toRfc7231String() }}
                </x-list-item>
            </x-list>
            <x-heading class="mt-8 border-b border-gray-300 pb-6" title="Charts" />
            <x-graphs.charts class="mt-6" :participant="$participant" :from="$report->period_from" :to="$report->period_to" />
            <div class="flex justify-end mt-8">
                <x-button-link size="md" :href="route('participants.reports.edit', [$participant, $report])">
                    Edit
                </x-button-link>
            </div>
        </div>
    </x-container>
</x-layout>
