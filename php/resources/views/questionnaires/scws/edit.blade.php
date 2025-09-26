<x-layout>
    @php
        $breadcrumbs = ['Questionnaires' => route('questionnaires.index')];
        $breadcrumbs['SCWBS'] = route('scws-questionnaires.index');

        if (isset($questionnaire->id)) {
            $breadcrumbs[$questionnaire->id] = route('scws-questionnaires.show', $questionnaire);
            $breadcrumbs['Edit'] = '';
        } else {
            $breadcrumbs['Create'] = '';
        }
    @endphp

    <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumbs" />

    <x-container>
        @if ($subscribed || !Auth::user()->is_staff)
            <div class="w-full lg:w-2/3 xl:w-1/2 mt-8">

                <x-heading class="mb-4" title="SCWBS questionnaire" />

                <div class="text-gray-700 text-sm">
                    <p class="mb-2">
                        Stirling Children’s Well-being Scale.
                    </p>
                    <p class="mb-2">
                        Here are some statements or descriptions about how you might have
                        been feeling or thinking about things over the past couple of weeks.
                    </p>
                    <p class="mb-2">
                        For each one please put a tick in the box which best describes your
                        thoughts and feelings; there are no right or wrong answers.
                    </p>
                </div>

                <x-errors class="mt-8" />

                @php
                    $cantComplete = (bool) session()->pull(
                        'questionnaires.scws.cant_complete',
                        !($questionnaire->completed ?? true),
                    );
                @endphp

                <form class="mt-8" method="POST"
                    action="{{ isset($questionnaire->id)
                        ? route('scws-questionnaires.update', $questionnaire)
                        : route('scws-questionnaires.store') }}"
                    x-data="{ cant_complete: @js($cantComplete), buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($questionnaire->id) ? 'PATCH' : 'POST')

                    <livewire:participant-selector :selected-participant="$participant ?? $questionnaire->participant" />

                    <x-select name="intervention_id" label="Intervention" class="w-full sm:w-72 mt-4" required
                        :data="$interventions->pluck('name', 'id')" :value="$questionnaire->intervention_id" />

                    <label
                        class="mt-8 flex items-center p-4 border border-red-300 rounded hover:bg-red-100 cursor-pointer">
                        <input name="cant_complete" type="checkbox" class="rounded w-5 h-5 checked:text-red-600"
                            value="1" x-model="cant_complete"
                            {{ old('cant_complete', $questionnaire->cant_complete) ? 'checked' : '' }}>
                        <div class="ml-4">
                            <span>I can't complete the questionnaire for this participant.</span>
                            <p class="mt-2 text-sm text-gray-700">If you can't, please add some comments as to why you
                                are
                                unable to fill it out.</p>
                        </div>
                    </label>
                    <div x-show="! cant_complete">
                        <ul class="mt-8 space-y-12">
                            @foreach (range(1, 15) as $questionNumber)
                                <li>
                                    <x-question :questionNumber="$questionNumber" :question="$questions[$questionNumber - 1]" :options="$options" :value='$questionnaire->{"answer_{$questionNumber}"}'
                                        :required="true" />
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <x-textarea name="comments" :value="$questionnaire->comments" class="mt-8" />

                    <div class="mt-12 flex justify-between items-center">
                        @if ($questionnaire->id)
                            <x-button-link variant="secondary" size="md" :href="route('scws-questionnaires.show', $questionnaire)">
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
