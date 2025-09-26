<x-layout>
    @php
        $breadcrumb = [];

        if (Auth::user()->is_admin) {
            $breadcrumb['Questionnaires'] = route('questionnaires.index');
        }

        $breadcrumb['NMRQ'] =  null;
    @endphp
    @can('viewAny', \App\Models\ResilienceQuestionnaire::class)
        <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumb" />
        @if (session()->pull('questionnaires.resilience.deleted'))
            <x-alert class="container mx-auto mb-6" type="success">Questionnaire deleted!</x-alert>
        @endif
        <x-container>
            <div class="flex justify-between items-center mb-6">
                <x-heading title="NMRQ" />
            </div>
            @if (Auth::user()->is_admin)
                <div class="flex justify-center rounded-md mb-6">
                    <a href="{{ route('questionnaires.index') }}"
                        class="relative inline-flex items-center rounded-l-md px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:z-10">
                        ALL
                    </a>
                    <a href="{{ route('scws-questionnaires.index') }}"
                        class="relative -ml-px inline-flex items-center px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:z-10">
                        SCWBS
                    </a>
                    <a href="{{ route('sdq-questionnaires.index') }}"
                        class="relative -ml-px inline-flex items-center px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:z-10">
                        SDQ
                    </a>
                    <a href="{{ route('resilience-questionnaires.index') }}"
                        class="relative -ml-px inline-flex items-center px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-10 shadow-inner bg-gray-100">
                        NMRQ
                    </a>
                    <a href="{{ route('participant-feedback.index') }}"
                        class="relative -ml-px inline-flex items-center rounded-r-md bg-white px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-10">
                        Feedback
                    </a>
                </div>
            @endif
            <x-tables.questionnaires :questionnaires="$questionnaires" hideType />
            <x-pagination-controls :collection="$questionnaires" />
        </x-container>
    @endcan
</x-layout>
