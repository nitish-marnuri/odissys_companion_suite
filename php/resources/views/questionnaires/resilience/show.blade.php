<x-layout>
    <x-breadcrumbs :breadcrumbs="[
        'Questionnaires' => route('participants.show', $questionnaire->participant) . '#questionnaires',
        'NMRQ' => route('resilience-questionnaires.index'),
        $questionnaire->id => null,
    ]" />

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">
            @if (session()->pull('resilience-questionnaires.updated'))
                <x-alert class="mb-6 -mt-4" type="success">Questionnaire updated!</x-alert>
            @endif

            <h1 class="text-3xl font-normal mb-2">NMRQ</h1>
            <div class="text-gray-700 text-sm mb-4">
                An abbreviated version of the Nicholson McBride Resilience Questionnaire.
            </div>

            <x-tabs :tabs="[['label' => 'Overview', 'tab' => '#overview'], ['label' => 'Answers', 'tab' => '#answers']]">
                <x-tabbed-content tab="#overview">
                    <x-heading title="Overview" />
                    <x-list class="mt-6">
                        <x-list-item label="Outcome">
                            <x-resilience-score :score="$questionnaire->score" />
                        </x-list-item>
                        <x-list-item label="Participant">
                            <x-link :href="route('participants.show', $questionnaire->participant)">{{ $questionnaire->participant->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="School">
                            <x-link :href="route('schools.show', $questionnaire->participant->school)">{{ $questionnaire->participant->school->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Intervention">
                            <x-link :href="route('interventions.show', $questionnaire->intervention)">{{ $questionnaire->intervention->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Created by">
                            <x-link :href="route('users.show', $questionnaire->submittedBy->id)">{{ $questionnaire->submittedBy->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Created at">
                            {{ $questionnaire->created_at->toRfc7231String() }}
                        </x-list-item>
                        <x-list-item label="Last updated">
                            {{ $questionnaire->updated_at->toRfc7231String() }}
                        </x-list-item>
                    </x-list>
                </x-tabbed-content>
                <x-tabbed-content tab="#answers">
                    <x-heading title="Answers" />
                    <x-list class="mt-6">
                        @foreach (range(1, 12) as $questionNumber)
                            <x-list-item wide
                                label="Q{{ $questionNumber }}. {{ $questions[$questionNumber - 1][0] }}">
                                <div class="flex justify-start items-center">
                                    <x-pill
                                        class="mr-2">{{ $questionnaire->{'answer_' . $questionNumber} }}/5</x-pill>
                                    <span class="text-gray-700">
                                        {{ $options['answered'][$questionnaire->{'answer_' . $questionNumber}] }}
                                    </span>
                                </div>
                            </x-list-item>
                        @endforeach
                    </x-list>
                </x-tabbed-content>
            </x-tabs>
            <div class="mt-8 justify-end flex space-x-4">
                @can('delete', Auth::user(), \App\Models\ResilienceQuestionnaire::class)
                    <form action="{{ route('resilience-questionnaires.destroy', $questionnaire) }}" method="post">
                        @method('delete')
                        @csrf
                        <x-button size="md" variant="emergency" type="submit" name="delete-button"
                            onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </x-button>
                    </form>
                @endcan
            </div>
        </div>
    </x-container>
</x-layout>
