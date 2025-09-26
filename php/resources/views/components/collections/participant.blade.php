@props(['participants', 'school' => null, 'createAction' => null, 'sortable' => false, 'hideSchool' => false])

@if ($participants->isNotEmpty())
    <x-tab-views title="Participants" :create-action="$createAction" :createModel="\App\Models\Participant::class">
        <x-pagination-tracker :collection="$participants" class="-mt-11" />
        <x-tabbed-content tab="#list">
            <div class="-mx-4 mt-8 sm:-mx-0 px-4">
                <x-tables.participant :participants="$participants" :sortable="$sortable" :hideSchool="$hideSchool" />
            </div>
        </x-tabbed-content>

        <x-tabbed-content tab="#grid">
            <x-grid class="lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($participants as $participant)
                    @php
                        $options = [
                            'Create disclosure' => route('participants.safeguarding-disclosures.create', $participant),
                            'Create report' => route('participants.reports.create', $participant),
                            'Create note' => route('participants.notes.create', $participant),
                        ];
                    @endphp
                    <x-cards.participant :participant="$participant" :href="route('participants.show', $participant)" :options="$options" :hideSchool="$hideSchool"/>
                @endforeach
            </x-grid>
        </x-tabbed-content>
    </x-tab-views>
@else
    <x-heading title="Participants" />
    <x-empty class="mt-6">
        <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
            @svg('heroicon-o-user-circle', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No participants found</p>
            <p>Once a participant has been created they can be accessed from here.</p>
            <x-button-link class="mt-6" :href="route('participants.create', $school ? ['school' => $school] : null)" variant="primary">Create participant</x-button-link>
        </div>
    </x-empty>
@endif
