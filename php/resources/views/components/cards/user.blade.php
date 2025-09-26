@props(['user'])

<li class="col-span-1 divide-y divide-gray-200 rounded-lg bg-white border-2 border-gray-200 shadow-md">
    <div class="flex w-full items-center justify-between space-x-4 p-4 rounded-t-lg bg-gray-50">
        <div class="flex-1 truncate">
            <div class="flex items-center space-x-3">
                <h3 class="text-m font-medium text-gray-900">
                    {{ $user->name }}
                </h3>
                <x-badge class="truncate">
                    {{ $user->type->label() }}
                </x-badge>
            </div>
            <p class="mt-1 truncate text-xs text-gray-500">
                @if ($user->is_staff)
                    {{ $user->schools->first()?->name }}
                @else
                    {{ $user->interventions->first()?->name }}
                @endif
            </p>
        </div>
        <x-avatars.user :user="$user" ring/>
    </div>
    <div>
        <div class="flex divide-x divide-gray-200">
            <div class="flex w-0 flex-1">
                <x-link href="{{ route('users.show', $user) }}"
                    class="relative inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-br-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-eye', 'size-5 shrink-0 text-gray-400')
                    View
                </x-link>
            </div>
            <div class="-ml-px flex w-0 flex-1">
                <x-link href="mailto:{{ $user->email }}"
                    class="relative -mr-px inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-bl-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-envelope', 'size-5 shrink-0 text-gray-400')
                    Email
                </x-link>
            </div>
        </div>
    </div>
</li>
