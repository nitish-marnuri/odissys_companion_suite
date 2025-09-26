<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="[
        'Questionnaires' => route('questionnaires.index'),
        'Participant feedback' => null,
        'Create' => null,
    ]" />

    <x-container>
        @if ($subscribed || !Auth::user()->is_staff)
            <div class="w-full lg:w-2/3 xl:w-1/2 mt-8">

                <x-heading class="mb-4" title="Participant feedback" />

                <x-errors class="mt-8" />

                <form class="mt-8" method="POST" action="{{ route('participant-feedback.store') }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf

                    <livewire:participant-selector :selected-participant="$participant ?? $questionnaire->participant" />

                    <x-select name="intervention_id" label="Intervention" class="w-full sm:w-72 mt-4" required
                        :data="$interventions->pluck('name', 'id')" :value="$feedback->intervention_id" />

                    <x-select name="age_group" label="Age group" class="w-full sm:w-72 mt-4" required
                        :data="$ageGroups" :value="$feedback->age_group ?? $age" default="Select an age group" />

                    <x-select name="gender" label="Gender identity" class="w-full sm:w-72 mt-4" required
                        :data="$genders" :value="$feedback->gender" default="Please select an option" />

                    <ul class="mt-12 space-y-12">
                        @foreach (range(1, 2) as $questionNumber)
                            <li>
                                <x-question :questionNumber="$questionNumber" :question="$questions[$questionNumber - 1]" :options="$options"
                                    :value='$feedback->{"answer_{$questionNumber}"}' :required="true" hide-question-number />
                            </li>
                        @endforeach

                        @if (empty($participant->outcomes()))
                            <li>
                                <x-question :questionNumber="3" question="Did/Do you feel like the sessions have helped?"
                                    :options="$options" :value='$feedback->{"answer_3"}' :required="true" hide-question-number />
                            </li>
                        @else
                            @foreach ($outcomes as $key => $value)
                                @if (in_array($key, array_keys($participant->outcomes())))
                                    <li>
                                        <x-question :questionNumber="$loop->index + 3" :question="$value"
                                            :options="$options" :value='$feedback->{"answer_" . ($loop->index + 3)}' :required="true" hide-question-number />
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>

                    <x-textarea name="like_most" label="What did/do you like most about the sessions?" class="w-full mt-8" :value="$feedback->like_most" required />
                    <x-textarea name="like_least" label="What did/do you like least about the sessions?" class="w-full mt-8" :value="$feedback->like_least" required />

                    <x-select name="recommendation_rating" label="How likely are you to recommend the sessions to others?" class="mt-8" required
                        :data="range(1, 10)" :value="$feedback->recommendation_rating" default="Please select a rating" description="1 = Not at all likely, 10 = Extremely likely"/>

                    <x-select name="intervention_rating" label="How would you rate the sessions overall?" class="mt-8" required
                        :data="range(1, 5)" :value="$feedback->recommendation_rating" default="Please select a rating" description="1 = Very low, 5 = Very high"/>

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
