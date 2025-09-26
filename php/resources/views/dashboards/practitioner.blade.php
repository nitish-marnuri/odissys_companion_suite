<x-layout>
    @php $practitioner = Auth::user(); @endphp
    <x-welcome :user="$user" />
    <x-container class="mb-12">

        <h2 class="text-xl font-light mb-6">Overview</h2>
        <ul class=" grid grid-cols-3 sm:grid-cols-5 xl:grid-cols-8 gap-2 lg:gap-4 mb-12">
            <x-dashboard.widget variant="3" title="Participants" resource="participants" :totalValue="$practitioner->participants()->count()" :recentValue="$practitioner->participants()->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="1" title="SCWBS" resource="scws-questionnaires" :totalValue="$practitioner->scwsQuestionnaires->count()" :recentValue="$practitioner->scwsQuestionnaires->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="2" title="SDQ" resource="sdq-questionnaires" :totalValue="$practitioner->sdqQuestionnaires->count()" :recentValue="$practitioner->sdqQuestionnaires->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="0" title="NMRQ" resource="resilience-questionnaires" :totalValue="$practitioner->resilienceQuestionnaires->count()" :recentValue="$practitioner->resilienceQuestionnaires->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="3" icon="chart-pie" title="Reports" resource="reports" :totalValue="$practitioner->reports->count()" :recentValue="$practitioner->reports->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="1" title="Disclosures" resource="disclosures" :totalValue="$practitioner->safeguardingDisclosures->count()" :recentValue="$practitioner->safeguardingDisclosures->filter(fn($q) => $q->created_at > now()->subDays(30))->count()">
            </x-dashboard.widget>
        </ul>
    </x-container>

    <x-container class="mb-12">
        <x-dashboard.assigned-schools />
    </x-container>

    {{-- <x-container>
        <x-dashboard.assigned-interventions />
    </x-container> --}}
</x-layout>
