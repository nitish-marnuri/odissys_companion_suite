<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Schools' => null]" />
    <x-container>
        <x-collections.school :schools="$schools" title="Schools" :create-action="route('schools.create')" />
        <x-pagination-controls :collection="$schools" />
    </x-container>
</x-layout>
