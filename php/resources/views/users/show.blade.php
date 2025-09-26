<x-layout>
    @can('view', Auth::user(), \App\Models\User::class)
        @php
            $itsMe = $user == Auth::user();

            if ($itsMe) {
                $breadcrumbs = [
                    'My Profile' => null,
                ];
            } else {
                $breadcrumbs = [
                    'Users' => route('users.index'),
                    $user->name => null,
                ];
            }

            $tabs = [
                [
                    'label' => 'Details',
                    'tab' => '#details',
                    'count' => null,
                ],
                [
                    'label' => 'Assignments',
                    'tab' => '#assignments',
                    'count' => $user->schools->count() + $user->interventions->count(),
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
                    'count' => $reports->total() + $termReports->total(),
                ],
            ];
        @endphp

        <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

        <x-container>
            <h1 class="text-3xl font-normal mb-4">{{ $user->name }}</h1>

            <x-tabs :tabs="$tabs">
                <x-tabbed-content tab="#details">
                    <div class="w-full xl:w-2/3">
                        @if (session()->pull('users.updated'))
                            <x-alert class="mb-6 -mt-4" type="success">User updated!</x-alert>
                        @endif

                        @if (session()->pull('password.changed'))
                            <x-alert class="mb-6 -mt-4" type="success">Password updated!</x-alert>
                        @endif

                        @if ($link = session()->pull('password.reset.link'))
                            <x-alert class="mb-6 -mt-4" type="success">
                                A password reset link has been sent!
                            </x-alert>
                        @endif

                        <div>
                            <div class="flex justify-between items-center">
                                <x-heading title="Details" />
                            </div>
                            <x-list class="mt-6">
                                <x-list-item label="Status">
                                    <x-badge variant="{{ $user->status->label() == 'Active' ? 'success' : 'secondary' }}">
                                        {{ $user->status->label() }}
                                    </x-badge>
                                </x-list-item>
                                <x-list-item label="Role">
                                    <x-badge>
                                        {{ $user->type->label() }}
                                    </x-badge>
                                </x-list-item>
                                <x-list-item label="Email">
                                    <x-link class="block" href="mailto:{{ $user->email }}">{{ $user->email }}</x-link>
                                </x-list-item>
                                <x-list-item label="Added on">{{ $user->created_at->format('jS F Y') }}</x-list-item>
                                @if ($itsMe || (Gate::allows('generate-password-reset-links') && $user->is_active))
                                    {{-- <form action="{{ route('users.password-reset', $user) }}" method="POST">
                                        @csrf
                                        <x-list-item label="Password">
                                            <x-button class="mt-1" variant="secondary" size="xs">
                                                {{ $pwdResetLink }}</x-button>
                                        </x-list-item>
                                    </form> --}}
                                    <x-list-item label="Password">
                                        <div class="flex justify-start space-x-4 items-center">
                                            @if ($itsMe || (Gate::allows('generate-password-reset-links') && $user->is_active))
                                            <x-button-link variant="secondary" size="xs" :href="route('users.show-change-password', $user)">
                                                Change password
                                            </x-button-link>
                                            @endif
                                            @if (Gate::allows('generate-password-reset-links') && $user->is_active)
                                                <form action="{{ route('users.password-reset', $user) }}" method="POST">
                                                    @csrf
                                                    <x-button variant="secondary" size="xs">
                                                        Send password reset link</x-button>
                                                </form>
                                            @endif
                                        </div>
                                    </x-list-item>
                                @endif
                            </x-list>
                            <div class="flex justify-end items-center mt-8">
                                @can('update', $user)
                                    <x-button-link size="md" :href="route('users.edit', $user)">
                                        Edit
                                    </x-button-link>
                                @endcan
                            </div>
                        </div>
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#interventions">
                    <div class="w-full xl:w-2/3">
                        <x-heading class="mb-6" title="Assigned interventions" />
                        <livewire:linked-interventions :user="$user" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#assignments">
                    <div class="w-full xl:w-2/3">
                        @if (!$user->is_staff)
                            <div class="mb-12">
                                <x-heading class="mb-6" title="Assigned interventions" />
                                <livewire:linked-interventions :user="$user" />
                            </div>
                        @endif
                        <x-heading class="mb-6" title="Assigned schools" />
                        <livewire:linked-schools :user="$user" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#notes">
                    <div class="w-full xl:w-2/3">
                        <x-heading class="mb-6" title="Notes" />
                        @if ($notes->isNotEmpty())
                            <x-pagination-tracker :collection="$notes" />
                            <div class="border-t-2 border-indigo-600">
                                @foreach ($notes as $note)
                                    <div class="border-b border-gray-200 pb-4">
                                        <div class="flex flex-wrap justify-between items-center text-sm pt-4">
                                            @can('view', $note->participant)
                                                <div class="flex items-center gap-x-2">
                                                    <x-avatars.participant :participant="$note->participant" size="sm" />
                                                    <x-link href="{{ route('participants.show', $note->participant) }}">
                                                        {{ $note->participant->name }}
                                                    </x-link>
                                                </div>
                                            @else
                                                <p class="sm:flex hidden items-center text-sm text-gray-600">
                                                    @svg('heroicon-o-lock-closed', ['class' => 'size-5 shrink-0 text-gray-400 mr-1'])
                                                    You do not have permission to view this note.
                                                </p>
                                            @endcan
                                            <div
                                                class="flex flex-wrap flex-row-reverse sm:flex-row items-center justify-end mt-2 sm:mt-0 w-full sm:w-auto">
                                                <p class="text-xs sm:text-sm text-gray-500 mr-0 sm:mr-2">
                                                    {{ $note->created_at->diffForHumans() }}
                                                </p>
                                                <p class="text-xs sm:text-sm text-gray-900 font-semibold mr-2 sm:mr-0">
                                                    {{ $note->created_at->format('H:i D, jS M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        @can('view', $note->participant)
                                            <p class="text-sm text-gray-600 pt-2">
                                                {!! nl2br(e($note->text)) !!}</p>
                                            <div class="text-xs flex justify-end items-center mt-6">
                                            </div>
                                        @else
                                            <p class="sm:hidden flex items-center text-sm text-gray-600 pt-4">
                                                @svg('heroicon-o-lock-closed', ['class' => 'size-5 shrink-0 text-gray-400 mr-1'])
                                                You do not have permission to view this note.
                                            </p>
                                        @endcan
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <x-empty class="mt-6">
                                <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                                    @svg('heroicon-o-pencil-square', 'size-24 shrink-0 text-indigo-500 mb-4')
                                    <p class="text-lg mb-2 font-semibold text-gray-700">No notes found</p>
                                    <p>Once a note has been created it can be accessed from here.</p>
                                </div>
                            </x-empty>
                        @endif
                        <x-pagination-controls :collection="$notes" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#disclosures">
                    <div class="w-full xl:w-2/3">
                        <x-heading class="mb-6" title="Safeguarding disclosures" />
                        <x-tables.disclosures :disclosures="$disclosures" hideUser />
                        <x-pagination-controls :collection="$disclosures" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#reports">
                    <div class="w-full xl:w-2/3 mb-12">
                        <x-heading class="mb-6" title="Participant reports" />
                        <x-tables.reports :reports="$reports" hideUser />
                        <x-pagination-controls :collection="$reports" />
                    </div>
                    <div class="w-full xl:w-2/3">
                        <x-heading class="mb-6" title="School reports" />
                        <x-tables.term-reports :reports="$termReports" hideUser />
                        <x-pagination-controls :collection="$termReports" />
                    </div>
                </x-tabbed-content>

                <x-tabbed-content tab="#questionnaires">
                    <div class="w-full xl:w-2/3">
                        <div class="flex justify-between items-center mb-6">
                            <x-heading title="Questionnaires" />
                        </div>
                        <x-tables.questionnaires :questionnaires="$questionnaires" hideUser hideIntervention />
                        <x-pagination-controls :collection="$questionnaires" />
                    </div>
                </x-tabbed-content>
            </x-tabs>
        </x-container>
    @endcan
</x-layout>
