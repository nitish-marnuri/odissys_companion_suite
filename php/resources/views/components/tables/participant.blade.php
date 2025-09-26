@props(['participants', 'sortable' => false, 'hideSchool' => false])

<x-table>
    <x-slot name="heading">
        @if ($sortable)
            <x-table-heading sortable mobileOnly>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        @sortablelink('name', 'Name')
                        @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                    </div>
                    <div class="flex items-center">
                        @sortablelink('status', 'Status')
                        @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                    </div>
                    @unless ($hideSchool)
                        <div class="flex items-center">
                            @sortablelink('school_id', 'School')
                            @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                        </div>
                    @endunless
                    <div class="flex items-center">
                        @sortablelink('created_at', 'Added')
                    </div>
                </div>
            </x-table-heading>
            <x-table-heading sortable hideOnMobile>@sortablelink('name', 'Name')</x-table-heading>
            <x-table-heading sortable hideOnMobile desktopOnly>@sortablelink('dob', 'Age')</x-table-heading>
            <x-table-heading sortable hideOnMobile desktopOnly>@sortablelink('status', 'Status')</x-table-heading>
            @unless ($hideSchool)
                <x-table-heading sortable hideOnMobile>@sortablelink('school_id', 'School')</x-table-heading>
            @endunless
            <x-table-heading sortable hideOnMobile>@sortablelink('created_at', 'Added')</x-table-heading>
        @else
            <x-table-heading label="Name" />
            <x-table-heading label="Age" hideOnMobile desktopOnly />
            <x-table-heading label="Status" hideOnMobile desktopOnly />
            @unless ($hideSchool)
                <x-table-heading label="School" hideOnMobile />
            @endunless
            <x-table-heading label="Added" hideOnMobile />
        @endif
        @if (!Auth::user()->is_staff)
            <x-table-heading label="Actions" hideOnMobile right />
        @endif
    </x-slot>
    @foreach ($participants as $participant)
        @php
            $options = [
                'Create disclosure' => route('participants.safeguarding-disclosures.create', $participant),
                'Create report' => route('participants.reports.create', $participant),
                'Create note' => route('participants.notes.create', $participant),
            ];
        @endphp
        <x-table-row>
            <x-table-cell>
                <div class="flex justify-start items-center">
                    <x-avatars.participant :participant="$participant" class="mr-4" />
                    <div>
                        <div class="flex items-center space-x-1">
                        <x-link href="{{ route('participants.show', $participant) }}">
                            <span class="text-lg/6 sm:text-sm">{{ $participant->name }}</span>
                        </x-link>
                        <x-badge class="sm:hidden" variant="{{ $participant->status->label() == 'Active' ? 'success' : 'primary' }}">
                            {{ $participant->status->label() }}
                        </x-badge>
                        </div>
                        @unless ($hideSchool)
                            <p class="sm:hidden text-xs text-gray-500 mt-1 sm:mt-0">
                                {{ $participant->school->name }}
                            </p>
                        @endunless
                    </div>
                </div>
            </x-table-cell>
            <x-table-cell hideOnMobile desktopOnly>
                {{ $participant->age() }}
            </x-table-cell>
            <x-table-cell hideOnMobile desktopOnly>
                <x-badge variant="{{ $participant->status->label() == 'Active' ? 'success' : 'primary' }}">
                    {{ $participant->status->label() }}
                </x-badge>
            </x-table-cell>
            @unless ($hideSchool)
                <x-table-cell hideOnMobile>
                    <x-link href="{{ route('schools.show', $participant->school) }}">
                        {{ $participant->school->name }}
                    </x-link>
                </x-table-cell>
            @endunless
            <x-table-cell hideOnMobile>
                {{ $participant->created_at->format('jS F Y') }}
            </x-table-cell>
            <x-table-cell right>
                <x-popup-menu :options="$options" button-styles="p-0" icon-styles="text-gray-900" />
            </x-table-cell>
        </x-table-row>
    @endforeach
</x-table>
