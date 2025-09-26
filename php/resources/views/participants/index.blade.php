<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Participants' => null]" />

    @php
        $createAction = route('participants.create');
    @endphp
    <x-container>
        <x-collections.participant sortable :participants="$participants" title="Participants" :create-action="$createAction" />
        <x-pagination-controls :collection="$participants" />
    </x-container>
</x-layout>
