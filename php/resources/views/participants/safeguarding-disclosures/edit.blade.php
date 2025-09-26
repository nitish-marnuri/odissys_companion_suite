<x-layout>
    @php
        $mode = 'Create';
        $breadcrumbs = [
            'Safeguarding disclosures' => null,
            'Create' => null,
        ];

        if (isset($safeguardingDisclosure)) {
            $mode = 'Edit';
        }

        if (isset($participant) && !isset($safeguardingDisclosure)) {
            $breadcrumbs = [
                $participant->name => route('participants.show', $participant),
                'Safeguarding' => route('participants.show', $participant) . '#disclosures',
                $mode => null,
            ];
        }

        if (isset($participant) && isset($safeguardingDisclosure)) {
            $breadcrumbs = [
                $participant->name => route('participants.show', $participant),
                'Safeguarding' => route('participants.show', $participant) . '#disclosures',
                $safeguardingDisclosure->id => route('participants.safeguarding-disclosures.show', [
                    $participant,
                    $safeguardingDisclosure,
                ]),
                $mode => null,
            ];
        }
    @endphp

    <x-breadcrumbs :breadcrumbs="$breadcrumbs" />

    <x-container>
        <div class="w-full lg:w-2/3 xl:w-1/2 mt-8">
            <x-heading class="mt-6 mb-6" title="{{ $mode }} safeguarding disclosure" />

            <x-errors class="mt-6" />

            @if ($mode === 'Create')
                <x-alert type="info" class="mb-6">
                    Please note that all safeguarding leads assigned to this school will be notified.
                </x-alert>
            @endif

            <form class="mt-6" method="POST"
                action="{{ isset($safeguardingDisclosure)
                    ? route('participants.safeguarding-disclosures.update', compact('participant', 'safeguardingDisclosure'))
                    : route('participants.safeguarding-disclosures.store', $participant) }}"
                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                @csrf
                @method(isset($safeguardingDisclosure) ? 'PATCH' : 'POST')

                <x-input name="School" :readonly="true" class="mb-4 w-full sm:w-72" :value="$participant->school->name" />
                <x-input name="Participant" :readonly="true" class="mb-4 w-full sm:w-72" :value="$participant->name" />
                @foreach ([
        'tell_me_more' => 'Can you tell me more about what happened?',
        'when_happened' => 'When did this happen?',
        'where_happened' => 'Where did this happen?',
        'involved_person' => 'Who was involved?',
        'witnessed' => 'Did anyone else witness what happened?',
        'feel_safe' => 'Does the discloser feel safe?',
    ] as $field => $label)
                    <x-textarea rows="4" :name="$field" :label="$label" class="mb-4" :value="isset($safeguardingDisclosure) ? $safeguardingDisclosure?->$field : ''"
                        :required="true" />
                @endforeach

                <div class="mt-8 flex justify-between space-x-4">
                    @if ($mode === 'Edit')
                        <x-button-link variant="secondary" size="md" :href="route('participants.safeguarding-disclosures.show', [
                            $participant,
                            $safeguardingDisclosure,
                        ])">
                            Cancel
                        </x-button-link>
                    @else
                        <x-button-link variant="secondary" size="md" :href="route('participants.show', $participant) . '#disclosures'">
                            Cancel
                        </x-button-link>
                    @endif
                    <x-button size="md" x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                </div>
            </form>

        </div>
    </x-container>
</x-layout>
