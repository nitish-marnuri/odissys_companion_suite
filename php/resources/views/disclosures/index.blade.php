<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Disclosures' => null]" />
    <x-container>
        <x-heading class="mb-6" title="Safeguarding disclosures" />
        <x-tables.disclosures :disclosures="$disclosures" />
        <x-pagination-controls :collection="$disclosures" />
    </x-container>
</x-layout>
