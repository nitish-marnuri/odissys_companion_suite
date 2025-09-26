<x-layout>
    @can('view', Auth::User(), \App\Models\Participant::class)
        <x-breadcrumbs class="mb-8" :breadcrumbs="['Participants' => route('participants.index'), $participant->name => '']" />

        <x-container>
            <h1 class="text-3xl font-normal mb-4">{{ $participant->name }}</h1>

            <x-tabs :tabs="[
                [
                    'label' => 'Summary',
                    'tab' => '#summary',
                    'count' => null,
                ],
                [
                    'label' => 'Charts',
                    'tab' => '#charts',
                    'count' => null,
                ],
                [
                    'label' => 'Notes',
                    'tab' => '#notes',
                    'count' => $notes->total(),
                ],
                [
                    'label' => 'Questionnaires',
                    'tab' => '#questionnaires',
                    'count' => $questionnaires->total(),
                ],
                [
                    'label' => 'Disclosures',
                    'tab' => '#disclosures',
                    'count' => $disclosures->total(),
                ],
                [
                    'label' => 'Reports',
                    'tab' => '#reports',
                    'count' => $reports->total(),
                ],
            ]">
                <x-tabbed-content tab="#summary">
                    <div class="w-full xl:w-2/3">
                        @if (session()->pull('participants.updated'))
                            <x-alert class="mb-6 -mt-4" type="success">Participant updated!</x-alert>
                        @endif

                        <div class="flex justify-between items-center">
                            <x-heading title="Summary" />
                        </div>

                        <x-list class="mt-6">
                            <x-list-item label="School">
                                <x-link :href="route('schools.show', $participant->school)">{{ $participant->school->name }}</x-link>
                            </x-list-item>
                            <x-list-item label="Most recent session">
                                {{ $participant->lastSession()?->format('jS F Y') ?? 'Awaiting first session' }}
                            </x-list-item>
                            @if ($participant->dob)
                                <x-list-item label="Date of birth">
                                    {{ $participant->dob->format('d/m/Y') }}
                                    <div class="text-sm text-gray-500 mt-1">
                                        Age {{ $participant->age() }}
                                    </div>
                                </x-list-item>
                            @endif
                            @if ($latestScws->isNotEmpty())
                                <x-list-item label="Latest SCWBS score">
                                    <p class="text-sm text-gray-500 mb-2">
                                        {{ $latestScws->first()->created_at->diffForHumans() }}
                                    </p>
                                    @php $scwbsScore = (new App\Support\Data\ScwsStats(null))->score($latestScws->first()); @endphp
                                    @if ($latestScws[1] ?? null)
                                        @php $previousScwbsScore = (new App\Support\Data\ScwsStats(null))->score($latestScws[1]); @endphp
                                    @endif
                                    <x-scwbs-score :score="$scwbsScore" :previousScore="$previousScwbsScore ?? null" :sdss="$latestScws->first()->has_sdss_issues" />
                                </x-list-item>
                            @endif

                            @if ($latestSdq->isNotEmpty())
                                @php $scores = $latestSdq->first()->calculateScores(); @endphp
                                <x-list-item label="Latest SDQ score">
                                    <x-sdq-score :sdq="$latestSdq->first()" includeDate />
                                </x-list-item>
                                <x-list-item label="Latest SDQ prosocial score">
                                    <x-sdq-score type="prosocial" :sdq="$latestSdq->first()" />
                                </x-list-item>
                            @endif

                            @if ($participant->latestResilienceQuestionnaire())
                                <x-list-item label="Latest NMRQ score">
                                    <p class="text-sm text-gray-500 mb-2">
                                        {{ $participant->latestResilienceQuestionnaire()->created_at->diffForHumans() }}
                                    </p>
                                    <x-resilience-score :score="$participant->latestResilienceQuestionnaire()->score" />
                                </x-list-item>
                            @endif
                            @if (!empty($participant->sensitive_areas))
                                <x-list-item label="Sensitive areas">
                                    {!! nl2br(e($participant->sensitive_areas)) !!}
                                </x-list-item>
                            @endif
                            <x-list-item label="Adverse childhood experiences">
                                <div class="space-y-4">
                                    @if (count($participant->aceAnswers()) > 0)
                                        <div class="-mt-1">
                                            @foreach ($participant->aceAnswers() as $x)
                                                <x-badge class="mt-1" variant="error">{{ $x }}</x-badge>
                                            @endforeach
                                        </div>
                                    @endif

                                    <x-collapsible-info showMessage="Show full checklist" hideMessage="Hide full checklist">
                                        <x-list class="space-y-1 mt-2">
                                            @foreach (config('portal.participants.ace') as $name => $label)
                                                <x-list-item label="{{ $label }}" wide>
                                                    {{ $participant->{$name}->label() }}
                                                </x-list-item>
                                            @endforeach
                                        </x-list>
                                    </x-collapsible-info>

                                    @if (!empty($participant->ace_notes))
                                        <div>{!! nl2br(e($participant->ace_notes)) !!}</div>
                                    @endif
                                </div>
                            </x-list-item>
                            <x-list-item label="Vulnerable behaviours">
                                <div class="space-y-4">
                                    <div class="-mt-1">
                                        @foreach ($participant->vulnerabilities() as $x)
                                            <x-badge class="mt-1">{{ $x }}</x-badge>
                                        @endforeach
                                    </div>
                                    @if (!empty($participant->vuln_notes))
                                        <div>{!! nl2br(e($participant->vuln_notes)) !!}</div>
                                    @endif
                                </div>
                            </x-list-item>
                            <x-list-item label="Challenging behaviours">
                                <div class="space-y-4">
                                    <div class="-mt-1">
                                        @foreach ($participant->challengingBehaviours() as $x)
                                            <x-badge class="mt-1">{{ $x }}</x-badge>
                                        @endforeach
                                    </div>
                                    @if (!empty($participant->behaviour_notes))
                                        <div>{!! nl2br(e($participant->behaviour_notes)) !!}</div>
                                    @endif
                                </div>
                            </x-list-item>
                            <x-list-item label="Desired outcomes">
                                <div class="space-y-4">
                                    <div class="-mt-1">
                                        @foreach ($participant->outcomes() as $x)
                                            <x-badge class="mt-1" variant="success">{{ $x }}</x-badge>
                                        @endforeach
                                    </div>
                                    @if (!empty($participant->outcome_notes))
                                        <div class="mt-4">{!! nl2br(e($participant->outcome_notes)) !!}</div>
                                    @endif
                                </div>
                            </x-list-item>
                            <x-list-item label="Photo consent">
                                <div class="-ml-1">
                                    @if ($participant->photo_consent)
                                        @svg('heroicon-o-check-circle', ['class' => 'size-7 shrink-0 text-green-500'])
                                    @else
                                        @svg('heroicon-o-x-circle', ['class' => 'size-7 shrink-0 text-gray-400'])
                                    @endif
                                </div>
                            </x-list-item>
                            <x-list-item label="Status">
                                {{ $participant->status->label() }}
                            </x-list-item>
                            <x-list-item label="Referred on">
                                {{ $participant->created_at->format('jS F Y') }}
                            </x-list-item>
                        </x-list>

                        @can('update', $participant)
                            <div class="flex justify-end items-center mt-8">
                                <x-button-link size="md" :href="route('participants.edit', $participant)">
                                    Edit
                                </x-button-link>
                            </div>
                        @endcan
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#notes">
                    <div class="w-full xl:w-2/3">
                        <x-notes :notes="$notes" :participant="$participant" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#disclosures">
                    <div class="w-full xl:w-2/3">
                        <div class="flex justify-between items-center mb-6">
                            <x-heading title="Safeguarding disclosures" />
                            <x-button-link size="small" :href="route('participants.safeguarding-disclosures.create', $participant)">
                                Create new
                            </x-button-link>
                        </div>
                        <x-tables.disclosures :disclosures="$disclosures" hideParticipant hideSchool />
                        <x-pagination-controls :collection="$disclosures" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#reports">
                    <div class="w-full xl:w-2/3">
                        <div class="flex justify-between items-center mb-6">
                            <x-heading title="Reports" />
                            <x-button-link size="small" :href="route('participants.reports.create', $participant)">
                                Create new
                            </x-button-link>
                        </div>
                        <x-tables.reports :reports="$reports" hideParticipant hideSchool />
                        <x-pagination-controls :collection="$reports" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#questionnaires">
                    <div class="w-full xl:w-2/3">
                        <div class="flex justify-between items-center mb-6">
                            <x-heading title="Questionnaires" />
                            <x-questionnaire-dropdown :participant="$participant" />
                        </div>
                        <x-tables.questionnaires :questionnaires="$questionnaires" hideParticipant hideSchool />
                        <x-pagination-controls :collection="$questionnaires" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#charts">
                    <div class="w-full xl:w-2/3">
                        <x-heading class="mb-2" title="Charts" />
                        <p class="text-sm text-gray-500 mb-6 border-b-2 border-indigo-600 pb-8">These charts represent a
                            participants progress over time using the data gathered from questionnaires.</p>

                        <x-graphs.charts class="mt-6" :participant="$participant" :from="$questionnaires->last()?->created_at" />
                    </div>
                </x-tabbed-content>
            </x-tabs>
        </x-container>
    @endcan
</x-layout>
