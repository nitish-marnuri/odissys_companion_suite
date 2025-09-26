<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Interventions' => null]" />
    <x-container>
        <x-collections.intervention :interventions="$interventions" title="Interventions" :create-action="route('interventions.create')" />
        <x-pagination-controls :collection="$interventions" />
    </x-container>
</x-layout>
