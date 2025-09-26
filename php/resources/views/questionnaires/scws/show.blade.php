<x-layout>
    <x-breadcrumbs :breadcrumbs="[
        'Questionnaires' => route('participants.show', $questionnaire->participant) . '#questionnaires',
        'SCWBS' => route('scws-questionnaires.index'),
        $questionnaire->id => null,
    ]" />

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">
            <h1 class="text-3xl font-normal mb-2">SCWBS</h1>
            <div class="text-gray-700 text-sm mb-4">
                Stirling children’s well-being scale questionnaire.
            </div>

            <x-tabs :tabs="[['label' => 'Overview', 'tab' => '#overview'], ['label' => 'Answers', 'tab' => '#answers']]">
                <x-tabbed-content tab="#overview">
                    @if (session()->pull('questionnaires.scws.updated'))
                        <x-alert class="mb-6 -mt-4" type="success">Questionnaire updated!</x-alert>
                    @endif
                    <x-heading title="Overview" />
                    <x-list class="mt-6">
                        @if ($questionnaire->completed)
                            <x-list-item label="Completed">
                                @svg('heroicon-o-check-circle', ['class' => 'text-green-500 size-7 shrink-0 -ml-1'])
                            </x-list-item>
                            <x-list-item label="Total score">
                                <x-scwbs-score :score="$score" :sdss="$questionnaire->has_sdss_issues" />
                            </x-list-item>
                        @else
                            <x-list-item label="Completed">
                                @svg('heroicon-o-x-circle', ['class' => 'size-7 shrink-0 text-gray-400 -ml-1'])
                            </x-list-item>
                        @endif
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
                    @if ($questionnaire->completed)
                        <x-list class="mt-6">
                            @foreach (range(1, 15) as $questionNumber)
                                <x-list-item wide label="Q{{ $questionNumber }}. {{ $questions[$questionNumber - 1] }}">
                                    <div class="flex justify-start items-center">
                                        <x-pill
                                            class="mr-2">{{ $questionnaire->{'answer_' . $questionNumber} }}/5</x-pill>
                                        <span class="text-gray-700">
                                            {{ $options[$questionnaire->{'answer_' . $questionNumber}] }}
                                        </span>
                                    </div>
                                </x-list-item>
                            @endforeach
                        </x-list>
                    @else
                        <x-empty class="mt-4">
                            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                                @svg('heroicon-o-list-bullet', 'size-24 shrink-0 text-indigo-500 mb-4')
                                <p class="text-lg mb-2 font-semibold text-gray-700">No answers found</p>
                                <p>Once the questionnaire has been completed the answers will appear here.</p>
                            </div>
                        </x-empty>
                    @endif
                </x-tabbed-content>
            </x-tabs>
            <div class="mt-8 flex justify-end space-x-4">
                @can('delete', Auth::user(), \App\Models\ScwsQuestionnaire::class)
                    <form action="{{ route('scws-questionnaires.destroy', $questionnaire) }}" method="post">
                        @method('delete')
                        @csrf
                        <x-button size="md" variant="emergency" type="submit" name="delete-button"
                            onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </x-button>
                    </form>
                @endcan
                @can('update', Auth::user(), \App\Models\ScwsQuestionnaire::class)
                    <x-button-link size="md" href="{{ route('scws-questionnaires.edit', $questionnaire) }}"
                        variant="primary">Edit</x-button-link>
                @endcan
            </div>
        </div>
    </x-container>
</x-layout>
