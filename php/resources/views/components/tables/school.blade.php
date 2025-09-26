@props(['schools'])

<x-table>
    <x-slot name="heading">
        <x-table-heading sortable mobileOnly>
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    @sortablelink('name', 'Name')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('address', 'Address')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('created_at', 'Added')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('subscribed', 'Subbed')
                </div>
            </div>
        </x-table-heading>
        <x-table-heading sortable hideOnMobile>@sortablelink('name', 'Name')</x-table-heading>
        <x-table-heading sortable hideOnMobile desktopOnly>@sortablelink('address', 'Address')</x-table-heading>
        <x-table-heading sortable hideOnMobile>@sortablelink('created_at', 'Added')</x-table-heading>
        <x-table-heading sortable center hideOnMobile>@sortablelink('subscribed', 'Subscribed')</x-table-heading>
    </x-slot>
    @foreach ($schools as $school)
        <x-table-row>
            <x-table-cell>
                <div class="flex justify-start items-center">
                    <x-avatars.school :school="$school" class="mr-4" />
                    <div class="truncate max-w-96">
                        <div class="flex items-center sm:justify-center space-x-1">
                            @if ($school->subscribed)
                                <div class="sm:w-0 sm:-ml-1">
                                    <x-subscribed-badge class="sm:text-white"/>
                                </div>
                            @else
                                <div class="w-0 -ml-1"></div>
                            @endif
                            <div class="truncate">
                                <x-link href="{{ route('schools.show', $school) }}">
                                    <span class="text-lg/6 sm:text-sm">{{ $school->name }}</span>
                                </x-link>
                            </div>
                        </div>
                        <div class="sm:hidden text-xs text-gray-500 truncate">
                            <div class="truncate">{{ implode(', ', $school->splitAddress()) }}</div>
                        </div>
                    </div>
                </div>
            </x-table-cell>
            <x-table-cell hideOnMobile desktopOnly>
                {{ implode(', ', $school->splitAddress()) }}
            </x-table-cell>
            <x-table-cell hideOnMobile>
                {{ $school->created_at->format('jS F Y') }}
            </x-table-cell>
            <x-table-cell hideOnMobile>
                @if ($school->subscribed)
                    <div class="flex justify-center">
                        <x-subscribed-badge class="size-7" />
                    </div>
                @endif
            </x-table-cell>
        </x-table-row>
    @endforeach
</x-table>
