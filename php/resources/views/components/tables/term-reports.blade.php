@props(['reports', 'hideParticipants' => false, 'hideSchool' => false, 'hideUser' => false])

<x-pagination-tracker :collection="$reports" />
@if ($reports->isNotEmpty())
    <x-table>
        <x-slot name="heading">
            <x-table-heading label="Period" hideOnMobile />
            <x-table-heading label="Status" hideOnMobile />
            @unless ($hideParticipants)
                <x-table-heading label="Participants" center hideOnMobile />
            @endunless
            @unless ($hideSchool)
                <x-table-heading label="School" hideOnMobile />
            @endunless
            @unless ($hideUser)
                <x-table-heading label="Created by" hideOnMobile desktopOnly />
            @endunless
            <x-table-heading label="Created at" hideOnMobile />
            <x-table-heading label="" hideOnMobile />
        </x-slot>

        @foreach ($reports as $report)
            <x-table-row>
                <x-table-cell>
                    <span class="text-md/6 sm:text-sm text-gray-900 font-semibold">{{ $report->period }}</span>
                    <x-table-data-list mobileOnly>
                        @unless ($hideParticipants)
                            <x-table-data-list-item label="Participants">
                                For {{ $report->participants->count() }} participants
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideSchool)
                            <x-table-data-list-item label="School">
                                At
                                @can('view', $report->school)
                                    <x-link href="{{ route('schools.show', $report->school) }}">
                                        {{ $report->school->name }}
                                    </x-link>
                                @else
                                    <x-redacted text="SCHOOL REDACTED" />
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideUser)
                            <x-table-data-list-item label="Created by">
                                By
                                @can('view', $report->createdBy)
                                    <x-link href="{{ route('users.show', $report->createdBy) }}">
                                        {{ $report->createdBy->name }}
                                    </x-link>
                                @else
                                    {{ $report->createdBy->name }}
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        <x-table-data-list-item label="Created at">
                            {{ $report->created_at->format('H:i D, jS M Y') }}
                        </x-table-data-list-item>
                    </x-table-data-list>
                </x-table-cell>
                <x-table-cell hideOnMobile>
                    @if ($report->completed)
                        <x-badge variant="success">Ready</x-badge>
                    @else
                        <x-badge variant="secondary">Draft</x-badge>
                    @endif
                </x-table-cell>
                @unless ($hideParticipants)
                    <x-table-cell center hideOnMobile>
                        {{ $report->participant_count }}
                    </x-table-cell>
                @endunless
                @unless ($hideSchool)
                    <x-table-cell hideOnMobile>
                        @can('view', $report->school)
                            <x-link href="{{ route('schools.show', $report->school) }}">
                                {{ $report->school->name }}
                            </x-link>
                        @else
                            <x-redacted text="SCHOOL REDACTED" />
                        @endcan
                    </x-table-cell>
                @endunless
                @unless ($hideUser)
                    <x-table-cell hideOnMobile desktopOnly>
                        @can('view', $report->createdBy)
                            <x-link href="{{ route('users.show', $report->createdBy) }}">
                                {{ $report->createdBy->name }}
                            </x-link>
                        @else
                            {{ $report->createdBy->name }}
                        @endcan
                    </x-table-cell>
                @endunless
                <x-table-cell hideOnMobile>
                    {{ $report->created_at->format('H:i D, jS M Y') }}
                </x-table-cell>
                <x-table-cell right>
                    <div class="flex space-x-4 justify-end">
                        @can('view', $report)
                            @if ($report->completed)
                                <x-button-link variant="outline" size="xs" :href="route('schools.reports.show', [$report->school_id, $report])">View</x-button-link>
                            @else
                                <x-button-link variant="outline" size="xs" :href="route('schools.reports.edit', [$report->school_id, $report])">
                                    Continue
                                </x-button-link>
                            @endif
                        @else
                            <x-button-link variant="disabled" size="xs"
                                title="You do not have permission to view this report">
                                @svg('heroicon-o-lock-closed', 'size-5 shrink-0 text-gray-600')
                            </x-button-link>
                        @endcan
                        @can('delete', $report)
                            <form action="{{ route('schools.reports.destroy', [$report->school, $report]) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <x-button variant="emergency" size="xs" onclick="return confirm('Are you sure?')">
                                    @svg('heroicon-o-trash', 'size-5 shrink-0 text-white')
                                </x-button>
                            </form>
                        @endcan
                    </div>
                </x-table-cell>
            </x-table-row>
        @endforeach
    </x-table>
@else
    <x-empty>
        <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
            @svg('heroicon-o-chart-bar', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No reports found</p>
            <p>Once a report has been created it can be accessed from here.</p>
        </div>
    </x-empty>
@endif
