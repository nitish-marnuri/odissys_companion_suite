<x-layout>
    <x-breadcrumbs :breadcrumbs="[
        'Questionnaires' => route('participants.show', $questionnaire->participant) . '#questionnaires',
        'SDQ' => route('sdq-questionnaires.index'),
        $questionnaire->id => null,
    ]" />

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">

            <h1 class="text-3xl font-normal mb-2">SDQ</h1>
            <div class="text-gray-700 text-sm mb-4">
                Strengths & difficulties questionnaire.
            </div>

            <x-tabs :tabs="[['label' => 'Overview', 'tab' => '#overview'], ['label' => 'Answers', 'tab' => '#answers']]">
                <x-tabbed-content tab="#overview">
                    @if (session()->pull('questionnaires.sdq.updated'))
                        <x-alert class="mb-6 -mt-4" type="success">Questionnaire updated!</x-alert>
                    @endif
                    <x-heading title="Overview" />
                    <x-list class="mt-6">
                        <x-list-item label="Total score">
                            <x-sdq-score :sdq="$questionnaire" />
                        </x-list-item>
                        <x-list-item label="Prosocial score">
                            <x-sdq-score type="prosocial" :sdq="$questionnaire" />
                        </x-list-item>
                        @if ($questionnaire->comments)
                            <x-list-item label="Comments">
                                {!! nl2br(e($questionnaire->comments)) !!}
                            </x-list-item>
                        @endif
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
                        @foreach (range(1, 25) as $questionNumber)
                            <x-list-item wide
                                label="Q{{ $questionNumber }}. {{ $sections[0]['questions'][$questionNumber - 1] }}">
                                <div class="flex justify-start items-center">
                                    <x-pill
                                        class="mr-2">{{ $questionnaire->{'answer_' . $questionNumber} }}/3</x-pill>
                                    <span class="text-gray-700">
                                        {{ $sections[0]['options'][$questionnaire->{'answer_' . $questionNumber}] }}
                                    </span>
                                </div>
                            </x-list-item>
                        @endforeach
                        <x-list-item wide label="Q26. {{ $sections[1]['questions'][0] }}">
                            <div class="flex justify-start items-center">
                                <x-pill class="mr-2">{{ $questionnaire->answer_26 }}/4</x-pill>
                                <span class="text-gray-700">
                                    {{ $sections[1]['options'][$questionnaire->answer_26] }}
                                </span>
                            </div>
                        </x-list-item>
                        @if (intval($questionnaire->answer_26) > 1)
                            @foreach (range(27, 32) as $questionNumber)
                                @php
                                    $question = $sections[2]['questions'][$questionNumber - 27];
                                    $options = $sections[2]['options'];

                                    if (is_array($question)) {
                                        $options = $question['options'];
                                        $question = $question['question'];
                                    }
                                @endphp

                                <x-list-item wide label="Q{{ $questionNumber }}. {{ $question }}">
                                    <div class="flex justify-start items-center">
                                        <x-pill
                                            class="mr-2">{{ $questionnaire->{'answer_' . $questionNumber} }}/4</x-pill>
                                        <span class="text-gray-700">
                                            {{ $options[$questionnaire->{'answer_' . $questionNumber}] ?? 0 }}
                                        </span>
                                    </div>
                                </x-list-item>
                            @endforeach
                        @endif
                    </x-list>
                </x-tabbed-content>
            </x-tabs>
            <div class="mt-8 justify-end flex space-x-4">
                @can('delete', Auth::user(), \App\Models\SdqQuestionnaire::class)
                    <form action="{{ route('sdq-questionnaires.destroy', $questionnaire) }}" method="post">
                        @method('delete')
                        @csrf
                        <x-button size="md" variant="emergency" type="submit" name="delete-button"
                            onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </x-button>
                    </form>
                @endcan
                @can('update', Auth::user(), \App\Models\SdqQuestionnaire::class)
                    <x-button-link size="md" href="{{ route('sdq-questionnaires.edit', $questionnaire) }}"
                        variant="primary">Edit</x-button-link>
                @endcan
            </div>
        </div>
    </x-container>
</x-layout>
