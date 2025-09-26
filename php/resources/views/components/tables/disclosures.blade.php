@props(['disclosures', 'hideParticipant' => false, 'hideSchool' => false, 'hideUser' => false])

<x-pagination-tracker :collection="$disclosures" />
@if ($disclosures->isNotEmpty())
    <x-table>
        <x-slot name="heading">
            @unless ($hideParticipant)
                <x-table-heading label="Participant" hideOnMobile />
            @endunless
            @unless ($hideSchool)
                <x-table-heading label="School" hideOnMobile desktopOnly />
            @endunless
            @unless ($hideUser)
                <x-table-heading label="Created by" hideOnMobile />
            @endunless
            <x-table-heading label="Created at" hideOnMobile />
            <x-table-heading label="" hideOnMobile right />
        </x-slot>

        @foreach ($disclosures as $disclosure)
            <x-table-row>
                <x-table-cell mobileOnly>
                    <x-table-data-list mobileOnly>
                        @unless ($hideParticipant)
                            <x-table-data-list-item label="Participant">
                                For
                                @can('view', [$disclosure->participant, $disclosure])
                                    <x-link href="{{ route('participants.show', $disclosure->participant) }}">
                                        {{ $disclosure->participant->name }}
                                    </x-link>
                                @else
                                    <x-redacted />
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideSchool)
                            <x-table-data-list-item label="School">
                                At
                                @can('view', [$disclosure->participant, $disclosure])
                                    <x-link href="{{ route('schools.show', $disclosure->participant->school) }}">
                                        {{ $disclosure->participant->school->name }}
                                    </x-link>
                                @else
                                    <x-redacted text="SCHOOL REDACTED" />
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideUser)
                            <x-table-data-list-item label="Created by">
                                By
                                <x-link href="{{ route('users.show', $disclosure->createdBy) }}">
                                    <span class="text-gray-700">{{ $disclosure->createdBy->name }}</span>
                                </x-link>
                            </x-table-data-list-item>
                        @endunless
                        <x-table-data-list-item label="Created at">
                            {{ $disclosure->created_at->format('H:i D, jS M Y') }}
                        </x-table-data-list-item>
                    </x-table-data-list>
                </x-table-cell>
                @unless ($hideParticipant)
                    <x-table-cell hideOnMobile>
                        @can('view', [$disclosure->participant, $disclosure])
                            <x-link href="{{ route('participants.show', $disclosure->participant) }}">
                                {{ $disclosure->participant->name }}
                            </x-link>
                        @else
                            <x-redacted />
                        @endcan
                    </x-table-cell>
                @endunless
                @unless ($hideSchool)
                    <x-table-cell hideOnMobile desktopOnly>
                        @can('view', [$disclosure->participant, $disclosure])
                            <x-link href="{{ route('schools.show', $disclosure->participant->school) }}">
                                {{ $disclosure->participant->school->name }}
                            </x-link>
                        @else
                            <x-redacted text="SCHOOL REDACTED" />
                        @endcan
                    </x-table-cell>
                @endunless
                @unless ($hideUser)
                    <x-table-cell hideOnMobile>
                        <x-link href="{{ route('users.show', $disclosure->createdBy) }}">
                            {{ $disclosure->createdBy->name }}
                        </x-link>
                    </x-table-cell>
                @endunless
                <x-table-cell hideOnMobile>
                    {{ $disclosure->created_at->format('H:i D, jS M Y') }}
                </x-table-cell>
                <x-table-cell right>
                    <div class="flex space-x-4 justify-end">
                        @can('view', [$disclosure->participant, $disclosure])
                            <x-button-link variant="outline" size="xs" :href="route('participants.safeguarding-disclosures.show', [
                                $disclosure->participant,
                                $disclosure,
                            ])">View</x-button-link>
                        @else
                            <x-button-link variant="disabled" size="xs"
                                title="You do not have permission to view this disclosure">
                                @svg('heroicon-o-lock-closed', 'size-5 shrink-0 text-gray-600')
                            </x-button-link>
                        @endcan
                    </div>
                </x-table-cell>
            </x-table-row>
        @endforeach
    </x-table>
@else
    <x-empty>
        <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
            @svg('heroicon-o-bell-alert', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No disclosures found</p>
            <p>Once a safeguarding disclosure has been created it can be accessed from here.</p>
        </div>
    </x-empty>
@endif
