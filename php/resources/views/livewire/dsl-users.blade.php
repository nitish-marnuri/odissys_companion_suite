<div>
    @php $dsls = $school->dsls->sortBy('name'); @endphp
    @if ($dsls->isEmpty())
        <x-empty class="mb-4">
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-bell-alert', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No safeguarding lead found</p>
                <p>Once a safeguarding lead has been assigned they can be accessed from here.</p>
            </div>
        </x-empty>
    @endif
    <x-list>
        @forelse ($school->dsls->sortBy('name') as $user)
            <x-list-item wide>
                <x-slot name="altLabel">
                    <div class="flex justify-start items-center">
                        <x-avatars.user :user="$user" class="mr-4" />
                        <x-link href="{{ route('users.show', $user) }}" class="mr-2">
                            {{ $user->name }}
                        </x-link>
                        <x-badge class="truncate">
                            {{ $user->type->label() }}
                        </x-badge>
                    </div>
                </x-slot>
                @can('update-schools')
                    <div class="w-full mt-2 sm:mt-0 sm:w-auto sm:flex sm:justify-end sm:items-center">
                        <button wire:click="remove(@js($user->id))"
                            title="Remove {{ $user->name }}'s assignment"
                            class="flex items-center p-2 rounded text-center border border-gray-300">
                            <p class="text-xs text-red-600">
                                Unassign
                            </p>
                        </button>
                    </div>
                @endcan
            </x-list-item>
        @empty
        @endforelse
        @can('update-schools')
            @php $eligibleUsers = $users->diff($school->dsls); @endphp
            @if ($eligibleUsers->count() > 0)
                <div class="flex justify-between items-center space-x-4 sm:space-x-16 py-6">
                    <dt
                        class="text-sm/6 font-medium text-gray-900 mb-1 sm:mb-auto flex flex-grow justify-start items-center">
                        <select wire:model="userId" id="user_id"
                            class="block w-full rounded-md bg-white px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6">
                            <option value="" selected hidden>
                                Please select a user
                            </option>
                            @foreach ($users->diff($school->dsls) as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </dt>
                    <dd class="-mt-1 sm:mt-0 text-sm/6 text-gray-700">
                        <div class="flex justify-end items-center">
                            <button wire:click="add" title="Assign {{ $user->name }}"
                                class="text-white text-sm p-2 rounded text-center border border-indigo-600 bg-indigo-600">
                                Assign
                            </button>
                        </div>
                    </dd>
                </div>
            @endif
            <x-errors />
        @endcan
    </x-list>
    <div>
        <x-alert type="info">
            Each school is resposibile for ensuring their DSL assignments are up to date.
        </x-alert>
    </div>
</div>
