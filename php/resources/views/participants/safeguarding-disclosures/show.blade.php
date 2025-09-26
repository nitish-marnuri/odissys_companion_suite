<x-layout>
    @can('view', $participant)
        <x-breadcrumbs :breadcrumbs="[
            $participant->name => route('participants.show', $participant),
            'Safeguarding' => route('participants.show', $participant) . '#disclosures',
            $safeguardingDisclosure->id => null,
        ]" />
    @endcan

    @php($canUpdate = \Illuminate\Support\Facades\Gate::allows('update', [$safeguardingDisclosure, $participant]))

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">
            @if (session()->pull('safeguarding-disclosures.created'))
                <x-alert class="mb-6" type="success">Safeguarding disclosure created!</x-alert>
            @endif

            @if (session()->pull('dsls.notified'))
                <x-alert class="mb-6" type="info">The safeguarding leads for this school have been notified</x-alert>
            @endif

            @if (session()->pull('safeguarding-disclosures.updated'))
                <x-alert class="mb-6" type="success">Safeguarding disclosure updated!</x-alert>
            @endif
            <div class="flex flex-col sm:flex-row justfy-start sm:justify-between sm:items-center mb-6">
                <x-heading title="Safeguarding disclosure" />
            </div>

            <x-list class="mt-6">
                <x-list-item label="Participant">
                    <x-link :href="route('participants.show', $participant)">{{ $participant->name }}</x-link>
                </x-list-item>

                <x-list-item label="School">
                    <x-link :href="route('schools.show', $participant->school)">{{ $participant->school->name }}</x-link>
                </x-list-item>

                <x-list-item label="Created by">
                    <x-link :href="route('users.show', $safeguardingDisclosure->createdBy)">{{ $safeguardingDisclosure->createdBy->name }}</x-link>
                </x-list-item>

                <x-list-item label="Can you tell me more about what happened?">
                    {!! html_entity_decode($safeguardingDisclosure->tell_me_more) !!}
                </x-list-item>

                <x-list-item label="When did this happen?">
                    {!! html_entity_decode($safeguardingDisclosure->when_happened) !!}
                </x-list-item>

                <x-list-item label="Where did this happen?">
                    {!! html_entity_decode($safeguardingDisclosure->where_happened) !!}
                </x-list-item>

                <x-list-item label="Who was involved?">
                    {!! html_entity_decode($safeguardingDisclosure->involved_person) !!}
                </x-list-item>

                <x-list-item label="Did anyone else witness what happened?">
                    {!! html_entity_decode($safeguardingDisclosure->witnessed) !!}
                </x-list-item>

                <x-list-item label="Does the discloser feel safe?">
                    {!! html_entity_decode($safeguardingDisclosure->feel_safe) !!}
                </x-list-item>

                <x-list-item label="Created at">
                    {{ $safeguardingDisclosure->created_at->toRfc7231String() }}
                </x-list-item>

                <x-list-item label="Last updated">
                    {{ $safeguardingDisclosure->updated_at->toRfc7231String() }}
                </x-list-item>
            </x-list>
            @if ($canUpdate)
                <div class="flex justify-end mt-8">
                    <x-button-link size="md" :href="route('participants.safeguarding-disclosures.edit', [$participant, $safeguardingDisclosure])">
                        Edit
                    </x-button-link>
                </div>
            @endif
        </div>

    </x-container>
</x-layout>
