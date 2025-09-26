<x-layout>
    <x-breadcrumbs :breadcrumbs="[
        'Questionnaires' => route('participants.show', $feedback->participant) . '#questionnaires',
        'Participant feedback' => null,
        $feedback->id => null,
    ]" />

    <x-container>
        <div class="w-full xl:w-2/3 mt-8">
            @if (session()->pull('questionnaires.feedback.submitted'))
                <x-alert class="mb-6 -mt-4" type="success">Feedback submitted!</x-alert>
            @endif

            <h1 class="text-3xl font-normal mb-2">Participant feedback</h1>

            <x-tabs :tabs="[['label' => 'Overview', 'tab' => '#overview'], ['label' => 'Answers', 'tab' => '#answers']]">
                <x-tabbed-content tab="#overview">
                    <x-heading title="Overview" />
                    <x-list class="mt-6">
                        <x-list-item label="Participant">
                            <x-link :href="route('participants.show', $feedback->participant)">{{ $feedback->participant->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="School">
                            <x-link :href="route('schools.show', $feedback->participant->school)">{{ $feedback->school->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Intervention">
                            <x-link :href="route('interventions.show', $feedback->intervention)">{{ $feedback->intervention->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Age group">
                            {{ $feedback->age_group }}
                        </x-list-item>
                        <x-list-item label="Gender identity">
                            {{ $feedback->gender }}
                        </x-list-item>
                        <x-list-item label="Created by">
                            <x-link :href="route('users.show', $feedback->submittedBy->id)">{{ $feedback->submittedBy->name }}</x-link>
                        </x-list-item>
                        <x-list-item label="Created at">
                            {{ $feedback->created_at->toRfc7231String() }}
                        </x-list-item>
                    </x-list>
                </x-tabbed-content>
                <x-tabbed-content tab="#answers">
                    <x-heading title="Answers" />
                    <x-list class="mt-6">
                        @foreach (range(1, 2) as $questionNumber)
                            <x-list-item wide label="{{ $questions[$questionNumber - 1] }}">
                                <div class="flex justify-start items-center">
                                    <x-pill class="mr-2">{{ $feedback->{'answer_' . $questionNumber} }}/5</x-pill>
                                    <span class="text-gray-700">
                                        {{ $options[$feedback->{'answer_' . $questionNumber}] }}
                                    </span>
                                </div>
                            </x-list-item>
                        @endforeach
                        @foreach (range(3, 8) as $questionNumber)
                            @if ($feedback->{'answer_' . $questionNumber})
                                <x-list-item wide
                                    label="{{ array_values($outcomes)[$questionNumber - 3] }}">
                                    <div class="flex justify-start items-center">
                                        <x-pill
                                            class="mr-2">{{ $feedback->{'answer_' . $questionNumber} }}/5</x-pill>
                                        <span class="text-gray-700">
                                            {{ $options[$feedback->{'answer_' . $questionNumber}] }}
                                        </span>
                                    </div>
                                </x-list-item>
                            @endif
                        @endforeach
                        <x-list-item wide label="What did/do you like most about the sessions?">
                            {{ $feedback->like_most }}
                        </x-list-item>
                        <x-list-item wide label="What did/do you like least about the sessions?">
                            {{ $feedback->like_least }}
                        </x-list-item>
                        <x-list-item wide label="How likely are you to recommend the sessions to others?">
                            <div class="flex justify-start items-center">
                                <x-pill class="mr-2">{{ $feedback->recommendation_rating }}/10</x-pill>
                            </div>
                        </x-list-item>
                        <x-list-item wide label="How would you rate the sessions overall?">
                            <div class="flex justify-start items-center">
                                <x-pill class="mr-2">{{ $feedback->intervention_rating }}/5</x-pill>
                            </div>
                        </x-list-item>
                    </x-list>
                </x-tabbed-content>
            </x-tabs>
            <div class="mt-8 justify-end flex space-x-4">
                @can('delete', Auth::user(), \App\Models\ParticipantFeedback::class)
                    <form action="{{ route('participant-feedback.destroy', $feedback) }}" method="post">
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
