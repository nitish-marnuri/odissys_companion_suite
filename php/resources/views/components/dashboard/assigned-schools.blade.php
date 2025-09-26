<div>
    @php $schools = Auth::user()->schools()->get()->sortBy('name'); @endphp
    <h2 class="text-xl font-light mb-6">My schools</h2>
    @if ($schools->isNotEmpty())
        @foreach ($schools as $school)
            <div x-data="{ open: false }" class="border-b border-gray-200">
                <a href="#" @click.prevent="open = ! open" class="flex justify-between items-center space-x-2 my-4">
                    <div class="flex items-center">
                        <x-avatars.school :school="$school" class="mr-4" />
                        <div class="pl-2 flex flex-wrap items-center">
                            <h2 class="max-w-52 sm:max-w-max text-xl font-semibold mr-2 truncate">{{ $school->name }}</h2>
                            <x-pill>{{ $school->activeParticipants->count() }}</x-pill>
                        </div>
                    </div>
                    <span :class="open ? 'rotate-180' : 'rotate-0'">@svg('heroicon-o-chevron-down', 'size-8 shrink-0')</span>
                </a>
                <div class="my-8" x-show="open" style="display:none;"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-[-10%]"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-[-10%]">
                    <div class="mb-4 flex justify-start">
                        <x-button-link variant="outline" href="{{ route('schools.show', $school) }}"
                            class="text-center w-full sm:w-auto text-sm">View
                            school</x-button-link>
                    </div>
                    <x-grid class="lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($school->activeParticipants->sortBy('name') as $participant)
                            @php
                                $options = [
                                    'Create disclosure' => route(
                                        'participants.safeguarding-disclosures.create',
                                        $participant,
                                    ),
                                    'Create report' => route('participants.reports.create', $participant),
                                    'Create note' => route('participants.notes.create', $participant),
                                ];
                            @endphp
                            <x-cards.participant :participant="$participant" hideSchool :href="route('participants.show', $participant)" :options="$options" />
                        @endforeach
                    </x-grid>
                    @if ($school->activeParticipants->count() == 0)
                            <x-empty>
                                <div
                                    class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                                    @svg('heroicon-o-user-circle', 'size-24 shrink-0 text-indigo-500 mb-4')
                                    <p class="text-lg mb-2 font-semibold text-gray-700">No participants found</p>
                                    <p>Once a participant has been created they will appear here.</p>
                                </div>
                            </x-empty>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <x-empty>
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-academic-cap', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No assignments found</p>
                <p>Once you have been assigned to a school you can access it from here.</p>
            </div>
        </x-empty>
    @endif
</div>
