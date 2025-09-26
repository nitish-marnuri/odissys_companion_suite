@props(['schools'])

@if ($schools->isNotEmpty())
    <x-tab-views title="Schools" :create-action="route('schools.create')" create-label="Create new" :createModel="\App\Models\School::class">
        <x-pagination-tracker :collection="$schools" class="-mt-11" />
        <x-tabbed-content tab="#grid">
            <x-grid class="mt-4">
                @foreach ($schools as $school)
                    <x-cards.school :school="$school" />
                @endforeach
            </x-grid>
        </x-tabbed-content>

        <x-tabbed-content tab="#list">
            <div class="-mx-4 sm:-mx-0  px-4">
                <x-tables.school :schools="$schools" />
            </div>
        </x-tabbed-content>
    </x-tab-views>
@else
    <x-heading title="Schools" />
    <x-empty class="mt-6">
        <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
            @svg('heroicon-o-academic-cap', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No schools found</p>
            <p>Assigned schools can be accessed from here.</p>
        </div>
    </x-empty>
@endif
