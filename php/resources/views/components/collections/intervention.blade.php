@props(['users', 'Interventions' => null])

<x-tab-views title="Interventions" :create-action="route('interventions.create')" create-label="Create new"
    :createModel="\App\Models\Intervention::class">
    <x-pagination-tracker :collection="$interventions" />
    <x-tabbed-content tab="#grid">
        <x-grid class="mt-4">
            @forelse ($interventions as $intervention)
                <x-cards.intervention :intervention="$intervention" />
            @empty
                <p class="p-4 text-2xl text-gray-500">No interventions found</p>
            @endforelse
        </x-grid>
    </x-tabbed-content>

    <x-tabbed-content tab="#list">
        <div class="-mx-4 sm:-mx-0  px-4">
            <x-tables.interventions :interventions="$interventions" />
        </div>
    </x-tabbed-content>
</x-tab-views>
