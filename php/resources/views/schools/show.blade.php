<x-layout>
    @can('viewAny', \App\Models\School::class)
        <x-breadcrumbs class="mb-8" :breadcrumbs="['Schools' => route('schools.index'), $school->name => null]" />
    @endcan

    <x-container>
        <div class="w-full xl:w-2/3">
            <x-errors class="mb-8" />
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-start mb-4">
            @if ($school->logo)
                <img src="{{ '/storage/' . $school->logo }}"
                    class="flex justify-center items-center size-52 sm:size-32 aspect-square rounded-full text-4xl mb-2 sm:mb-0 mr-0 sm:mr-8" />
            @else
                <div
                    class="flex justify-center items-center font-light size-24 aspect-square rounded-full bg-indigo-600 text-white text-4xl mb-4 sm:mb-0 mr-0 sm:mr-8">
                    {{ $school->initials() }}
                </div>
            @endif
            <div class="flex sm:flex-col flex-col-reverse">
                <h1 class="text-3xl font-normal text-center sm:text-left mt-4 sm:mt-0 mb-4 sm:mb-0">{{ $school->name }}
                </h1>
                @can('update', $school)
                    @if ($school->logo)
                        <div class="flex justify-center sm:justify-start space-x-2 items-center sm:mt-2 mb-4 sm:mb-0">
                            <form method="delete" action="{{ route('schools.destroy-logo', $school) }}"
                                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                                @csrf
                                <button x-bind:disabled="buttonDisabled" class="flex justify-start items-center space-x-2">
                                    @svg('heroicon-o-trash', ['class' => 'size-5 shrink-0 text-red-500'])
                                    <span type="submit" class="text-gray-500 text-xs">Remove avatar</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('schools.store-logo', $school) }}"
                            enctype="multipart/form-data" class="mb-4 sm:mb-0" x-data="{ buttonDisabled: false }"
                            x-on:submit="buttonDisabled = true">
                            @csrf
                            <input class="hidden" type="file" id="logo-upload" name="logo" />
                            <script>
                                document.getElementById('logo-upload').addEventListener('change', function() {
                                    var fileName = this.files[0] ? this.files[0].name : null;
                                    document.getElementById('logo-filename').textContent = fileName ?? '';
                                });
                            </script>
                            <div class="flex justify-center sm:justify-start space-x-4 items-center sm:mt-2">
                                <label for="logo-upload"
                                    class="w-72 text-xs text-gray-500 rounded-md cursor-pointer border-dashed border-2 py-1 px-2">
                                    <span id="logo-filename">Click here to select an avatar</span>
                                </label>
                                <x-button x-bind:disabled="buttonDisabled" size="small">
                                    @svg('heroicon-o-cloud-arrow-up', ['class' => 'size-5 shrink-0 text-white'])
                                </x-button>
                            </div>
                        </form>
                    @endif
                @endcan
            </div>
        </div>

        <x-tabs :tabs="[
            [
                'label' => 'Summary',
                'tab' => '#summary',
                'count' => null,
            ],
            [
                'label' => 'Contacts',
                'tab' => '#contacts',
                'count' => null,
            ],
            [
                'label' => 'Assignments',
                'tab' => '#assignments',
                'count' => $userCount,
            ],
            [
                'label' => 'Participants',
                'tab' => '#participants',
                'count' => $participants->total(),
            ],
            [
                'label' => 'Reports',
                'tab' => '#reports',
                'count' => $reports->total(),
            ],
        ]">
            <x-tabbed-content tab="#summary">
                <div class="w-full xl:w-2/3">
                    @if (session()->pull('schools.updated'))
                        <x-alert class="mb-8" type="success">School updated!</x-alert>
                    @endif

                    <div>
                        <x-heading title="Summary" />
                        <x-list class="mt-6">
                            @if ($school->school_number)
                                <x-list-item label="School number">{{ $school->school_number }}</x-list-item>
                            @endif
                            <x-list-item label="Address">
                                @foreach ($school->splitAddress() as $address)
                                    <div>{{ $address }}</div>
                                @endforeach
                                <div>{{ $school->postcode }}</div>
                            </x-list-item>
                            <x-list-item label="Email">
                                @foreach ($school->splitEmails() as $email)
                                    <x-link class="block"
                                        href="mailto:{{ $email }}">{{ $email }}</x-link>
                                @endforeach
                            </x-list-item>
                            @if ($school->telephone)
                                <x-list-item label="Telephone">
                                    <x-link href="tel:{{ $school->telephone }}">
                                        {{ $school->telephone }}
                                    </x-link>
                                </x-list-item>
                            @endif
                            @if ($school->website)
                                <x-list-item label="Website">
                                    <x-link href="{{ $school->websiteUrl() }}" target="_blank">
                                        <div class="flex space-x-2 items-center">
                                            <span>{{ $school->website }}</span>
                                            @svg('heroicon-o-arrow-top-right-on-square', ['class' => 'size-5 shrink-0 text-gray-500'])
                                        </div>
                                    </x-link>
                                </x-list-item>
                            @endif
                            @if ($school->sector)
                                <x-list-item label="Sector">{{ $school->sector->label() }}</x-list-item>
                            @endif
                            @if ($school->type)
                                <x-list-item label="Type">{{ $school->type->label() }}</x-list-item>
                            @endif
                            @if ($school->medium)
                                <x-list-item label="Medium">{{ $school->medium->label() }}</x-list-item>
                            @endif
                            @if ($school->aln)
                                <x-list-item label="ALN school">{{ $school->aln ? 'Yes' : 'No' }}</x-list-item>
                            @endif
                            @if ($school->local_authority)
                                <x-list-item label="Local authority">{{ $school->local_authority }}</x-list-item>
                            @endif
                            @if ($school->religious_charter)
                                <x-list-item label="Religious charter">{{ $school->religious_charter }}</x-list-item>
                            @endif
                            <x-list-item label="Status">
                                <x-badge
                                    variant="{{ $school->status->label() == 'Active' ? 'success' : 'secondary' }}">
                                    {{ $school->status->label() }}
                                </x-badge>
                            </x-list-item>
                            <x-list-item label="Subscription">
                                @if ($school->subscribed)
                                    <div class="flex items-center space-x-1 -ml-1">
                                        <x-subscribed-badge class="size-7" />
                                        <span>Subscribed</span>
                                    </div>
                                @else
                                    <div class="flex justify-start items-center space-x-2 -ml-1">
                                        @svg('heroicon-o-x-circle', ['class' => 'size-7 shrink-0 text-gray-400'])
                                        <span class="text-gray-500">Not subscribed.</span>
                                        <x-link href="https://odissys.com/how-to-join-us/" target="_blank">
                                            Find out more
                                        </x-link>
                                    </div>
                                @endif
                            </x-list-item>
                            <x-list-item label="Added on">{{ $school->created_at->format('jS F Y') }}</x-list-item>
                        </x-list>

                        @can('update', $school)
                            <div class="flex justify-end mt-8">
                                <x-button-link size="md" :href="route('schools.edit', $school)">
                                    Edit
                                </x-button-link>
                            </div>
                        @endcan
                    </div>
                </div>
            </x-tabbed-content>

            <x-tabbed-content tab="#contacts">
                <div class="w-full xl:w-1/2 space-y-12">
                    <div>
                        <x-heading class="mb-1" title="Gatekeeper" />
                        <p class="text-sm text-gray-500 mb-6">
                            Gatekeepers can approve school access to staff members self-registering for an ODISSYS
                            account.
                        </p>
                        <livewire:gatekeepers :school="$school" />
                    </div>
                    <div>
                        <x-heading class="mb-1" title="Designated safeguarding lead" />
                        <p class="text-sm text-gray-500 mb-6">
                            Designated safeguarding leads qill receive email notification when a safeguarding concern is
                            raised.
                        </p>
                        <livewire:dsl-users :school="$school" />
                    </div>
                </div>
            </x-tabbed-content>

            <x-tabbed-content tab="#assignments">
                <div class="w-full xl:w-1/2">
                    <div class="flex items-center justify-between mb-6">
                        <x-heading title="Assigned users" />
                        @can('create', \App\Models\User::class)
                            <x-button-link size="default" variant="primary"
                                href="{{ route('users.create', ['school' => $school]) }}"
                                class="text-white bg-indigo-600 hover:bg-indigo-500 focus-visible:outline-indigo-600">
                                Invite user
                            </x-button-link>
                        @endcan
                    </div>
                    <livewire:linked-users :school="$school" />
                </div>
            </x-tabbed-content>

            <x-tabbed-content tab="#participants">
                <x-collections.participant :participants="$participants" :school="$school" hideSchool :createAction="route('participants.create', $school ? ['school' => $school] : null)" />
                <x-pagination-controls :collection="$participants" tab="#participants" />
            </x-tabbed-content>

            <x-tabbed-content tab="#reports">
                <div class="w-full xl:w-2/3">
                    @if (session()->pull('schools.reports.deleted'))
                        <x-alert class="mb-8" type="success">Report deleted!</x-alert>
                    @endif

                    @if (session()->pull('schools.reports.no_participants'))
                        <x-alert class="mb-8" type="warning">No sessions within date range</x-alert>
                    @endif

                    <div class="flex justify-between items-center mb-6" x-data="{ buttonDisabled: false }"
                        x-on:submit="buttonDisabled = true">
                        <x-heading title="Reports" />

                        <!-- Modal toggle -->
                        <div x-data="{ form: false }">
                            @can('create', \App\Models\TermReport::class)
                                <x-button-link size="small" :href="route('schools.reports.create', $school)" @click.prevent="form = true"
                                    href="#">
                                    Create new
                                </x-button-link>
                            @endcan

                            <!-- Main modal -->
                            <div x-show="form" id="authentication-modal" tabindex="-1"
                                class="flex overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-70">
                                <div class="relative p-4 w-full max-w-sm max-h-full">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow-lg border border-gray-200">
                                        <!-- Modal header -->
                                        <div
                                            class="flex items-center justify-between p-4 border-b rounded-t border-gray-200">
                                            <h3 class="text-xl font-light text-gray-900 ">
                                                Select report dates
                                            </h3>
                                            <button type="button"
                                                class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-full text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                                                @click.prevent="form = false">
                                                <svg class="w-3 h-3" aria-hidden="true"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 14 14">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                        <!-- Modal body -->
                                        <div class="p-4">
                                            <x-errors class="mb-4" />
                                            <form action="{{ route('schools.reports.create', $school) }}"
                                                x-data="{ reportButtonDisabled: false }" x-on:submit="reportButtonDisabled = true"
                                                method="GET">
                                                <div class="flex justify-between">
                                                    <x-input name="period_from" type="date" label="From"
                                                        value="{{ now()->subWeeks(14)->format('Y-m-d') }}" />
                                                    <x-input name="period_to" type="date" label="To"
                                                        value="{{ now()->format('Y-m-d') }}" />
                                                </div>
                                                <div class="mt-8">
                                                    <x-button variant="primary" type="submit"
                                                        class="w-full text-center" x-bind:disabled="buttonDisabled"
                                                        x-text="reportButtonDisabled ? 'Generating...' : 'Generate draft report'">
                                                        Generate draft report
                                                    </x-button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <x-tables.term-reports :reports="$reports" :hideSchool="true" />
                </div>
            </x-tabbed-content>
        </x-tabs>
    </x-container>
</x-layout>
