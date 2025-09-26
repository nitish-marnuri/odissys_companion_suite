<x-layout>
    @can('view-note-history')
        @php
            $breadcrumbs = [
                $participant->name => route('participants.show', $participant),
                'Notes' => route('participants.show', $participant) . '#notes',
                $note->id => null,
                'History' => '',
            ];
        @endphp

        <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

        <x-container>
            <div class="w-full lg:w-2/3 mt-12">
                <x-heading class="mb-8" title="Note history" />

                <ul role="list" class="border-t-2 border-indigo-600">
                    @foreach ($note->history()->orderBy('id', 'asc')->get() as $history)
                        <x-note-historical :note="$history" />
                    @endforeach
                </ul>
            <div class="flex justify-start mt-8">
                <x-button-link href="{{ route('participants.show', $participant) . '#notes' }}"
                    variant="secondary" size="md">Back</x-button-link>
            </div>
            </div>
        </x-container>
    @endcan
</x-layout>
