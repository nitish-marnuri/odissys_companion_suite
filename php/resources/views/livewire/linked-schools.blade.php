<div>
    @if ($user->schools->isEmpty())
        <x-empty class="mb-4">
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-academic-cap', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No assignments found</p>
                <p>Assigned schools can be accessed from here.</p>
            </div>
        </x-empty>
    @endif
    <x-list>
        @php $redacted = 0; @endphp
        @forelse ($user->schools as $school)
            @can('view', $school)
                <x-list-item wide>
                    <x-slot name="altLabel">
                        <div class="flex justify-start items-center">
                            <x-avatars.school :school="$school" class="mr-4" />
                            <x-link href="{{ route('schools.show', $school) }}" class="mr-2">
                                {{ $school->name }}
                            </x-link>
                        </div>
                    </x-slot>
                    @can('link-schools')
                        <div class="w-full mt-2 sm:mt-0 sm:w-auto sm:flex sm:justify-end sm:items-center">
                            <button wire:click="remove(@js($school->id))"
                                title="Remove assignment at {{ $school->name }}"
                                class="flex items-center p-2 rounded text-center border border-gray-300">
                                <p class="text-xs text-red-600">
                                    Unassign
                                </p>
                            </button>
                        </div>
                    @endcan
                </x-list-item>
            @else
                @php $redacted++; @endphp
            @endcan
        @empty
        @endforelse
        @if ($redacted > 0)
            <div class="pt-4">
                <x-alert type="info">
                    You do not have permission to view all of the schools assigned to this user
                </x-alert>
            </div>
        @endif
        @can('link-schools')
            <div class="flex justify-between items-center space-x-4 sm:space-x-16 py-6">
                <dt class="text-sm/6 font-medium text-gray-900 mb-1 sm:mb-auto flex flex-grow justify-start items-center">
                    <select wire:model="schoolId" id="school_id"
                        class="block w-full rounded-md bg-white px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6">
                        <option value="" selected hidden>
                            Please select a school
                        </option>
                        @foreach ($schools->diff($user->schools) as $school)
                            <option value="{{ $school->id }}">
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                </dt>
                <dd class="-mt-1 sm:mt-0 text-sm/6 text-gray-700">
                    <div class="flex justify-end items-center">
                        <button wire:click="add" title="Assign {{ $school->name }}"
                            class="p-2 text-sm text-white rounded block text-center border border-indigo-600 bg-indigo-600">
                            Assign
                        </button>
                    </div>
                </dd>
            </div>
            <x-errors class="my-4" />
        @endcan
    </x-list>
</div>
