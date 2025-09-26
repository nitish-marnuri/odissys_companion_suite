<div>
    @php $keeper = $school->gatekeeper->first(); @endphp
    @if (!$keeper)
        <x-empty class="mb-4">
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-hand-raised', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No gatekeeper found</p>
                <p>Once a gatekeeper has been assigned they can be accessed from here.</p>
            </div>
        </x-empty>
    @endif
    <x-list>
        @if ($keeper)
            <x-list-item wide>
                <x-slot name="altLabel">
                    <div class="flex justify-start items-center">
                        <x-avatars.user :user="$keeper" class="mr-4"/>
                        <x-link href="{{ route('users.show', $keeper) }}" class="mr-2">
                            {{ $keeper->name }}
                        </x-link>
                        <x-badge class="truncate">
                            {{ $keeper->type->label() }}
                        </x-badge>
                    </div>
                </x-slot>
                @can('update-schools')
                    <div class="w-full mt-2 sm:mt-0 sm:w-auto sm:flex sm:justify-end sm:items-center">
                        <button wire:click="remove(@js($keeper->id))"
                            title="Remove {{ $keeper->name }}'s assignment"
                            class="flex items-center p-2 rounded text-center border border-gray-300">
                            <p class="text-xs text-red-600">
                                Unassign
                            </p>
                        </button>
                    </div>
                @endcan
            </x-list-item>
        @endif
        @can('update-schools')
            @if ($school->users->count() > 0 && ! $keeper)
                <div class="flex justify-between items-center space-x-4 sm:space-x-16 py-6">
                    <dt
                        class="text-sm/6 font-medium text-gray-900 mb-1 sm:mb-auto flex flex-grow justify-start items-center">
                        <select wire:model="userId" id="user_id"
                            class="block w-full rounded-md bg-white px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6">
                            <option value="" selected hidden>
                                Please select a user
                            </option>
                            @foreach ($users->diff($school->gatekeeper) as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </dt>
                    <dd class="-mt-1 sm:mt-0 text-sm/6 text-gray-700">
                        <div class="flex justify-end items-center">
                            <button wire:click="add" title="Assign"
                                class="p-2 rounded text-sm text-center text-white border border-indigo-600 bg-indigo-600">
                                Assign
                            </button>
                        </div>
                    </dd>
                </div>
            @endif
            <x-errors />
        @endcan
    </x-list>
</div>
