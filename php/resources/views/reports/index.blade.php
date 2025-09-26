<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Reports' => null]" />
    <x-container>
        <x-heading class="mb-6" title="Reports" />
        <x-tables.reports :reports="$reports" />
        <x-pagination-controls :collection="$reports" />
    </x-container>
</x-layout>
