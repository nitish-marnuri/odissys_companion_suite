<x-layout>
    @php
        $breadcrumbs = ['Questionnaires' => route('questionnaires.index')];
        $breadcrumbs['SDQ'] = route('sdq-questionnaires.index');

        if (isset($questionnaire->id)) {
            $breadcrumbs[$questionnaire->id] = route('sdq-questionnaires.show', $questionnaire);
            $breadcrumbs['Edit'] = '';
        } else {
            $breadcrumbs['Create'] = '';
        }
    @endphp

    <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumbs" />

    <x-container>
        @if ($subscribed || !Auth::user()->is_staff)
            <div class="w-full lg:w-2/3 xl:w-1/2 mt-8">
                <x-heading class="mb-4" title="SDQ" />

                <div class="text-gray-700 text-sm">
                    <p class="mb-2">
                        Strengths & difficulties questionnaire.
                    </p>
                    <p class="mb-2">For each item, please mark the box for Not True, Somewhat True or Certainly True.
                    </p>
                    <p class="mb-2">It would help us if you answered all items as best you can even if you are not
                        absolutely certain or the item seems daft!</p>
                    <p>Please give your answers on the basis
                        of the child's behaviour over the last six months.</p>
                </div>

                <x-errors class="mt-8" />


                <form class="mt-8" method="POST"
                    action="{{ isset($questionnaire->id)
                        ? route('sdq-questionnaires.update', $questionnaire)
                        : route('sdq-questionnaires.store') }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($questionnaire->id) ? 'PATCH' : 'POST')

                    <livewire:participant-selector :selected-participant="$participant ?? $questionnaire->participant" />

                    <x-select name="intervention_id" label="Intervention" class="w-full sm:w-72 mt-4" required
                        :data="$interventions->pluck('name', 'id')" :value="$questionnaire->intervention_id" />

                    <ul class="mt-8 space-y-12">
                        @foreach (range(1, 25) as $questionNumber)
                            <li>
                                <x-question :questionNumber="$questionNumber" :question="$sections[0]['questions'][$questionNumber - 1]" :options="$sections[0]['options']" :value='$questionnaire->{"answer_{$questionNumber}"}'
                                    :required="true" />
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-12" x-data="{ answer_26: @js(intval(old('answer_26', $questionnaire->answer_26))) }">
                        <x-question x-model="answer_26" :questionNumber="26" :question="$sections[1]['questions'][0]" :options="$sections[1]['options']"
                            :value='$questionnaire->answer_26' :required="true" />

                        <ul x-show="answer_26 > 1" class="mt-8 space-y-12">
                            @foreach (range(27, 32) as $questionNumber)
                                <li>
                                    <x-question :questionNumber="$questionNumber" :question="$sections[2]['questions'][$questionNumber - 27]" :options="$sections[2]['options']"
                                        :value='$questionnaire->{"answer_{$questionNumber}"}' :required="true" />
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <x-textarea name="comments" :value="$questionnaire->comments" class="mt-8" />

                    <div class="mt-12 flex justify-between items-center">
                        @if ($questionnaire->id)
                            <x-button-link variant="secondary" size="md" :href="route('sdq-questionnaires.show', $questionnaire)">
                                Cancel
                            </x-button-link>
                        @else
                            <x-button-link variant="secondary" size="md" :href="route('participants.show', $participant) . '#questionnaires'">
                                Cancel
                            </x-button-link>
                        @endisset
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
