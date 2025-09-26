<x-layout>

    @php
        $scwbs = $scwsQuestionnaires->completedLast30Days();
        $sdq = $sdqQuestionnaires->completedLast30Days();
        $resilience = $resilienceQuestionnaires->completedLast30Days();
        $rprts = $reports->createdLast30Days();
        $diclosures = $safeguardingDisclosures->completedLast30Days();
        $notes = $notes->createdLast7Days();
        $fb = $feedback->createdLast7Days();
        $prtpnts = $participants->createdLast30Days();
        $items = collect($scwbs)
            ->merge($sdq)
            ->merge($resilience)
            ->merge($rprts)
            ->merge($diclosures)
            ->merge($notes)
            ->merge($prtpnts)
            ->merge($fb)
            ->sortByDesc('created_at')
            ->splice(0, 100);
    @endphp

    <x-welcome :user="$user" />

    <x-container class="mb-12">

        <h2 class="text-xl font-light mb-6">Overview</h2>
        <ul class=" grid grid-cols-3 sm:grid-cols-5 xl:grid-cols-8 gap-2 lg:gap-4">
            <x-dashboard.widget variant="0" title="Schools" resource="schools" :totalValue="$schools->activeCount()"
                recentText="Subscribed" :recentValue="$schools->subscribedCount()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="3" title="Participants" resource="participants" :totalValue="$participants->count()"
                :recentValue="$prtpnts->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="1" title="Users" resource="users" :totalValue="$users->active()->count()" :recentValue="$users->createdLast30Days()->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="2" title="SCWBS" resource="scws-questionnaires" :totalValue="$scwsQuestionnaires->count()"
                :recentValue="$scwbs->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="0" title="SDQ" resource="sdq-questionnaires" :totalValue="$sdqQuestionnaires->count()"
                :recentValue="$sdq->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="3" title="NMRQ" resource="resilience-questionnaires" :totalValue="$resilienceQuestionnaires->count()"
                :recentValue="$resilience->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="1" icon="chart-pie" title="Reports" resource="reports" :totalValue="$reports->count()"
                :recentValue="$rprts->count()">
            </x-dashboard.widget>

            <x-dashboard.widget variant="2" title="Disclosures" resource="disclosures" :totalValue="$safeguardingDisclosures->count()"
                :recentValue="$diclosures->count()">
            </x-dashboard.widget>
        </ul>
    </x-container>

    <x-container class="mb-12">
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 xl:gap-4">
            <x-dashboard.newsfeed :items="$items" />
        </div>
    </x-container>

    <x-container class="mb-12">
        <x-dashboard.assigned-schools />
    </x-container>

    {{-- <x-container>
        <x-dashboard.assigned-interventions />
    </x-container> --}}
</x-layout>
