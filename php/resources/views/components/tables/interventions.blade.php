@props(['interventions'])

<x-table>
    <x-slot name="heading">
        <x-table-heading sortable mobileOnly>
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    @sortablelink('forename', 'Name')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('created_at', 'Added')
                </div>
            </div>
        </x-table-heading>
        <x-table-heading sortable hideOnMobile>@sortablelink('name', 'Name')</x-table-heading>
        <x-table-heading label="Labels" hideOnMobile />
        <x-table-heading sortable hideOnMobile>@sortablelink('created_at', 'Added')</x-table-heading>
    </x-slot>
    @forelse ($interventions as $intervention)
        <x-table-row>
            <x-table-cell>
                <div class="flex justify-start items-center">
                    <x-avatars.intervention :intervention="$intervention" class="mr-4" />
                    <div class="truncate max-w-96">
                        <div class="flex items-center sm:justify-center space-x-1">
                            <div class="truncate">
                                <x-link href="{{ route('interventions.show', $intervention) }}">
                                    <span class="text-lg/6 sm:text-sm">{{ $intervention->name }}</span>
                                </x-link>
                            </div>
                        </div>
                        <div class="sm:hidden text-xs text-gray-500 truncate">
                            <div class="truncate">
                                <span class="text-gray-500 mr-1">
                                    {{ $intervention->labels }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-table-cell>
            <x-table-cell hideOnMobile class="truncate">
                @if ($intervention->labels)
                    @foreach (explode(',', $intervention->labels) as $label)
                        <x-badge variant="success" class="mr-1">{{ ucfirst(trim($label)) }}</x-badge>
                    @endforeach
                @endif
            </x-table-cell>
            <x-table-cell hideOnMobile>
                {{ $intervention->created_at->format('jS F Y') }}
            </x-table-cell>
        </x-table-row>
    @empty
        <x-table-row>
            <x-table-cell colspan="5">
                No interventions found
            </x-table-cell>
        </x-table-row>
    @endforelse
</x-table>
