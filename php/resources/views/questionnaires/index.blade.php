<x-layout>
    @can('view-all-questionnaires')
        <x-breadcrumbs class="mb-4" :breadcrumbs="['Questionnaires' => null]" />
        <x-container>
            <div class="flex justify-between items-center mb-6">
                <x-heading title="All questionnaires" />
            </div>

            @if (Auth::user()->is_admin)
                <div class="flex justify-center rounded-md mb-6">
                    <a href="{{ route('questionnaires.index') }}"
                        class="relative inline-flex items-center rounded-l-md px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:z-10 shadow-inner bg-gray-100">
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
                        class="relative -ml-px inline-flex items-center bg-white px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-10">
                        NMRQ
                    </a>
                    <a href="{{ route('participant-feedback.index') }}"
                        class="relative -ml-px inline-flex items-center rounded-r-md bg-white px-3 py-2 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-10">
                        Feedback
                    </a>
                </div>
            @endif

            <x-tables.questionnaires :questionnaires="$questionnaires" hideIntervention/>
            <x-pagination-controls :collection="$questionnaires" />
        </x-container>
    @endcan
    @cannot('view-all-questionnaires')
        <x-container>
            <div class="grid min-h-full place-items-center bg-white px-6 py-24 sm:py-32 lg:px-8">
                <div class="text-center">
                    <p class="flex flex-col items-center justify-center text-base font-semibold text-indigo-600 mb-12">
                        @svg('heroicon-o-hand-raised', ['class' => 'size-32 shrink-0'])
                    </p>
                    <h1 class="mt-4 text-balance text-5xl font-semibold tracking-tight text-gray-900 sm:text-7xl">Restricted Area</h1>
                    <p class="mt-6 text-pretty text-lg font-medium text-gray-500 sm:text-xl/8">YOU SHALL NOT PASS!</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a href="/" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Home</a>
                    </div>
                </div>
            </div>
        </x-container>
    @endcannot
</x-layout>
