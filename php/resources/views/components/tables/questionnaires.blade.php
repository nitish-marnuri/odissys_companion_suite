@props([
    'questionnaires',
    'hideType' => false,
    'hideParticipant' => false,
    'hideSchool' => false,
    'hideUser' => false,
    'hideIntervention' => false
])

<x-pagination-tracker :collection="$questionnaires" />
@if ($questionnaires->isNotEmpty())
    <x-table>
        <x-slot name="heading">
            @unless ($hideType)
                <x-table-heading label="Type" hideOnMobile />
            @endunless
            @unless ($hideParticipant)
                <x-table-heading label="Participant" hideOnMobile />
            @endunless
            @unless ($hideSchool)
                <x-table-heading label="School" hideOnMobile desktopOnly />
            @endunless
            @unless ($hideUser)
                <x-table-heading label="Created by" hideOnMobile />
            @endunless
            {{-- @unless ($hideIntervention)
                <x-table-heading label="Intervention" hideOnMobile />
            @endunless --}}
            <x-table-heading label="Created at" hideOnMobile />
            <x-table-heading hideOnMobile />
        </x-slot>

        @foreach ($questionnaires as $questionnaire)
            @php
                if ($questionnaire->type === 'scws') {
                    $type = 'SCWBS';
                    $resource = 'scws-questionnaires';
                } elseif ($questionnaire->type === 'sdq') {
                    $type = 'SDQ';
                    $resource = 'sdq-questionnaires';
                } elseif ($questionnaire->type === 'nmrq') {
                    $type = 'NMRQ';
                    $resource = 'resilience-questionnaires';
                } elseif ($questionnaire->type === 'feedback') {
                    $type = 'Feedback';
                    $resource = 'participant-feedback';
                } elseif ($questionnaire->type === 'feedback') {
                    $type = 'Feedback';
                    $resource = 'participant-feedback';
                }
            @endphp

            <x-table-row>
                <x-table-cell mobileOnly>
                    @unless ($hideType)
                        <span class="text-gray-900 font-semibold text-md/6 sm:text-sm">{{ $type }}</span>
                    @endunless
                    <x-table-data-list>
                        @unless ($hideParticipant)
                            <x-table-data-list-item label="Participant">
                                For
                                @can('view', $questionnaire)
                                    <x-link href="{{ route('participants.show', $questionnaire->participant) }}">
                                        {{ $questionnaire->participant->name }}
                                    </x-link>
                                @else
                                    <x-redacted />
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideSchool)
                            <x-table-data-list-item label="School">
                                At
                                @can('view', $questionnaire)
                                    <x-link href="{{ route('schools.show', $questionnaire->participant->school) }}">
                                        {{ $questionnaire->participant->school->name }}
                                    </x-link>
                                @else
                                    <x-redacted text="SCHOOL REDACTED" />
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        @unless ($hideUser)
                            <x-table-data-list-item label="Created by">
                                By
                                @can('view', $questionnaire->submittedBy)
                                    <x-link href="{{ route('users.show', $questionnaire->submittedBy) }}">
                                        {{ $questionnaire->submittedBy->name }}
                                    </x-link>
                                @else
                                    <span class="text-gray-700">{{ $questionnaire->submittedBy->name }}</span>
                                @endcan
                            </x-table-data-list-item>
                        @endunless
                        {{-- @unless ($hideIntervention)
                            <x-table-data-list-item label="Intervention">
                                With
                                <x-link href="{{ route('interventions.show', $questionnaire->intervention ?? 1) }}">
                                    {{ $questionnaire->intervention?->name }}
                                </x-link>
                            </x-table-data-list-item>
                        @endunless --}}
                        <x-table-data-list-item label="Created on">
                            {{ $questionnaire->created_at->format('H:i D, jS M Y') }}
                        </x-table-data-list-item>
                    </x-table-data-list>
                </x-table-cell>
                @unless ($hideType)
                    <x-table-cell hideOnMobile>
                        <span class="text-gray-900 font-semibold">{{ $type }}</span>
                    </x-table-cell>
                @endunless
                @unless ($hideParticipant)
                    <x-table-cell hideOnMobile>
                        @can('view', $questionnaire)
                            <x-link href="{{ route('participants.show', $questionnaire->participant) }}">
                                {{ $questionnaire->participant->name }}
                            </x-link>
                        @else
                            <x-redacted />
                        @endcan
                    </x-table-cell>
                @endunless
                @unless ($hideSchool)
                    <x-table-cell hideOnMobile desktopOnly>
                        @can('view', $questionnaire)
                            <x-link href="{{ route('schools.show', $questionnaire->participant->school) }}">
                                {{ $questionnaire->participant->school->name }}
                            </x-link>
                        @else
                            <x-redacted text="SCHOOL REDACTED" />
                        @endcan
                    </x-table-cell>
                @endunless
                @unless ($hideUser)
                    <x-table-cell hideOnMobile>
                        @can('view', $questionnaire->submittedBy)
                            <x-link href="{{ route('users.show', $questionnaire->submittedBy) }}">
                                {{ $questionnaire->submittedBy->name }}
                            </x-link>
                        @else
                            {{ $questionnaire->submittedBy->name }}
                        @endcan
                    </x-table-cell>
                @endunless
                {{-- @unless ($hideIntervention)
                    <x-table-cell hideOnMobile>
                        <x-link href="{{ route('interventions.show', $questionnaire->intervention) }}">
                            {{ $questionnaire->intervention->name }}
                        </x-link>
                    </x-table-cell>
                @endunless --}}
                <x-table-cell hideOnMobile>
                    {{ $questionnaire->created_at->format('H:i D, jS M Y') }}
                </x-table-cell>
                <x-table-cell right>
                    <div class="flex space-x-4 justify-end">
                        @can('view', $questionnaire)
                            <x-button-link variant="outline" size="xs" :href="route($resource . '.show', $questionnaire)">View</x-button-link>
                        @else
                            <x-button-link variant="disabled" size="xs"
                                title="You do not have permission to view this questionnaire">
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
            @svg('heroicon-o-chat-bubble-left-right', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No questionnaires found</p>
            <p>Once a questionnaire has been created it can be accessed from here.</p>
        </div>
    </x-empty>
@endif
