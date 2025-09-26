@props(['users'])

<x-table>
    <x-slot name="heading">
        <x-table-heading sortable mobileOnly>
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    @sortablelink('forename', 'Name')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('type', 'Role')
                    @svg('heroicon-o-chevron-up-down', ['class' => 'size-5 shrink-0'])
                </div>
                <div class="flex items-center">
                    @sortablelink('created_at', 'Added')
                </div>
            </div>
        </x-table-heading>
        <x-table-heading sortable hideOnMobile>@sortablelink('forename', 'Name')</x-table-heading>
        <x-table-heading sortable hideOnMobile>@sortablelink('type', 'Role')</x-table-heading>
        <x-table-heading label="Association" hideOnMobile desktopOnly />
        <x-table-heading sortable hideOnMobile>@sortablelink('created_at', 'Added')</x-table-heading>
    </x-slot>
    @forelse ($users as $user)
        <x-table-row>
            <x-table-cell>
                <div class="flex justify-start items-center">
                    <x-avatars.user :user="$user" class="mr-4"/>
                    <div>
                        <x-link href="{{ route('users.show', $user) }}">
                            <span class="text-lg/6 sm:text-sm">{{ $user->name }}</span>
                        </x-link>
                        <div class="sm:hidden text-xs text-gray-500">
                            @if ($user->is_staff)
                                {{ $user->schools->first()?->name }}
                            @else
                                {{ $user->interventions->first()?->name }}
                            @endif
                        </div>
                    </div>
                </div>
            </x-table-cell>
            <x-table-cell>
                <div class="text-right sm:text-left">
                    <x-badge>
                        {{ $user->type->label() }}
                    </x-badge>
                </div>
            </x-table-cell>
            <x-table-cell hideOnMobile desktopOnly>
                @if ($user->is_staff)
                    {{ $user->schools->first()?->name }}
                @else
                    {{ $user->interventions->first()?->name }}
                @endif
            </x-table-cell>
            <x-table-cell hideOnMobile>
                {{ $user->created_at->format('jS F Y') }}
            </x-table-cell>
        </x-table-row>
    @endforeach
</x-table>
