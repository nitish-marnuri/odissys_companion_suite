<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="[
        'Questionnaires' => route('questionnaires.index'),
        'NMRQ' => route('resilience-questionnaires.index'),
        $questionnaire->id ?? 'Create' => null,
    ]" />

    <x-container>
        @if ($subscribed || !Auth::user()->is_staff)
            <div class="w-full lg:w-2/3 xl:w-1/2 mt-8">

                <x-heading class="mb-4" title="NMRQ" />


                <div class="text-gray-700 text-sm">
                    <p class="mb-2">
                        An abbreviated version of the Nicholson McBride Resilience Questionnaire.
                    </p>
                    <p>
                        For each question, score yourself between 1 and 5, where 1 = strongly disagree and 5 = strongly
                        agree.
                        Please be honest.
                    </p>
                </div>

                <x-errors class="mt-8" />

                <form class="mt-8" method="POST" action="{{ route('resilience-questionnaires.store') }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($questionnaire->id) ? 'PATCH' : 'POST')

                    <livewire:participant-selector :selected-participant="$participant ?? $questionnaire->participant" />

                    <x-select name="intervention_id" label="Intervention" class="w-full sm:w-72 mt-4" required
                        :data="$interventions->pluck('name', 'id')" :value="$questionnaire->intervention_id" />

                    <ul class="mt-12 space-y-12">
                        @foreach (range(1, 12) as $questionNumber)
                            <li>
                                <x-question :questionNumber="$questionNumber" :question="$questions[$questionNumber - 1][0]" :altQuestion="$questions[$questionNumber - 1][1]" :options="$options['unanswered']"
                                    :value='$questionnaire->{"answer_{$questionNumber}"}' :required="true" />
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-12 flex justify-between items-center">
                        <x-button-link variant="secondary" size="md" :href="route('resilience-questionnaires.index')">
                            Cancel
                        </x-button-link>
                        <x-button size="md" x-bind:disabled="buttonDisabled"
                            x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                    </div>
                </form>

            </div>
        @else
            <div class="mt-8 w-full">
                <x-subscription-required type="questionnaire" />
            </div>
        @endif
    </x-container>
</x-layout>
