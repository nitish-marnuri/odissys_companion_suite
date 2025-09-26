@props(['report'])

<x-table>
    <x-slot name="heading">
        <x-table-heading label="#" />
        <x-table-heading label="Name" />
        <x-table-heading label="Sessions" center hideOnMobile desktopOnly />
        <x-table-heading label="Summary" hideOnMobile wide />
        <x-table-heading label="Recommendation" hideOnMobile desktopOnly />
        <x-table-heading label="Engagement" center />
        <x-table-heading label="Impact" center />
    </x-slot>

    @foreach ($report->participants as $participant)
        <x-table-row>
            <x-table-cell>
                <span class="font-semibold text-gray-900">{{ $loop->iteration }}</span>
            </x-table-cell>
            <x-table-cell>
                <x-link href="{{ route('participants.show', $participant->participant) }}">
                    {{ $participant->participant->name }}
                </x-link>
            </x-table-cell>
            <x-table-cell center hideOnMobile desktopOnly>
                {{ $participant->session_count }}
            </x-table-cell>
            <x-table-cell hideOnMobile>
                @if ($participant->focus)
                    <div class="mb-2">
                        <span class="font-semibold text-gray-900">Focus: </span>
                        {{ $participant->focus }}
                    </div>
                @endif
                <div>
                    <span class="font-semibold text-gray-900">Feedback: </span>{!! nl2br(e($participant->summary)) !!}
                </div>
            </x-table-cell>
            <x-table-cell hideOnMobile desktopOnly>
                {{ $participant->recommendation }}
            </x-table-cell>
            <x-table-cell center>
                @if (isset($participant->engagement_rating))
                    <x-report-rating :rating="$participant->engagement_rating" />
                @endif
            </x-table-cell>
            <x-table-cell center>
                @if (isset($participant->impact_rating))
                    <x-report-rating :rating="$participant->impact_rating" />
                @endif
            </x-table-cell>
        </x-table-row>
    @endforeach
</x-table>
