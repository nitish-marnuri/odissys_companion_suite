@props(['note'])

<div class="border-b border-gray-200 pb-4">
    <div class="flex flex-wrap justify-between items-center text-sm pt-4">
        <div class="flex items-center gap-x-2">
            <x-avatars.user :user="$note->createdBy()->first()" size="sm"/>
            <x-link href="{{ route('users.show', $note->createdBy()->first()) }}">
                {{ $note->createdBy()->first()->name }}
            </x-link>
            @if ($note->staff)
                <x-badge class="bg-gray-200 text-gray-700">Staff</x-badge>
            @endif
        </div>
        <div class="flex flex-wrap flex-row-reverse sm:flex-row items-center justify-end mt-2 sm:mt-0 w-full sm:w-auto">
            <p class="text-xs sm:text-sm text-gray-500 mr-0 sm:mr-2">
                {{ $note->created_at->diffForHumans() }}
            </p>
            <p class="text-xs sm:text-sm text-gray-900 font-semibold mr-2 sm:mr-0">
                {{ $note->created_at->format('H:i D, jS M Y') }}
            </p>
        </div>
    </div>
    <p class="text-sm text-gray-600 pt-2">
        {!! nl2br(e( $note->text)) !!}
    </p>
    <div class="text-xs flex justify-between items-center mt-6">
        <div class="flex items-center">
            <x-link href="{{ route('participants.notes.edit', [$note->participant, $note]) }}">
                Edit
            </x-link>
            @if ($note->isEdited())
                @can('view-note-history')
                    <span class="text-gray-500 mx-2">|</span>
                    <x-link href="{{ route('participants.notes.history', [$note->participant, $note]) }}">
                        View history
                    </x-link>
                @endcan
            @endif
        </div>
    </div>
</div>

{{-- <li class="relative flex gap-x-4" x-data="{ open: false }">
    <div class="first:hidden absolute -bottom-10 left-0 top-0 first:top-4 flex w-6 justify-center">
        <div class="w-0.5 bg-gray-200"></div>
    </div>
    <div class="flex justify-center items-center z-30 mt-3 size-6 shrink-0 text-xs rounded-full bg-teal-500 text-white">
        <div>{{ $note->createdBy->initials() }}</div>
    </div>
    <div
        class="flex-auto rounded-md shadow-sm p-3 ring-1 ring-inset ring-gray-200 border border-gray-200 bg-gray-50 overflow-y-hidden">
        <div class="flex justify-between gap-x-4">
            <div class="flex items-center py-0.5 text-xs/5 text-gray-500">
                <x-link variant="large"
                    href="{{ route('users.show', $note->createdBy) }}">{{ $note->createdBy->name }}</x-link>
            </div>
            @php
                $dateDiff = $note->created_at->diffInYears(now()) < 1 ? 1 : 2;
            @endphp
            <span title="{{ $note->created_at->toRfc7231String() }}"
                class="flex-none py-0.5 text-xs/5 text-gray-500 hover:cursor-help">{{ $note->created_at->diffForHumans(parts: $dateDiff) }}</span>
        </div>
        <p class="text-sm/6 text-gray-700" :class="open ? '' : 'truncate'">
            {{ $note->text }}
            @if ($note->isEdited())
                <p class="text-xs mt-1 text-gray-500 italic">
                    Edited by
                    {{ $note->history->last()->createdBy->name }}
                    @can('view-note-history')
                        <x-link href="{{ route('participants.notes.history', compact('participant', 'note')) }}"
                            class="mr-4">
                            View changes
                        </x-link>
                    @endcan
                </p>
            @endif
        </p>
        <div class="text-xs flex justify-between items-center mt-1">
            <div class="flex items-center">
                <x-link href="{{ route('participants.notes.edit', compact('participant', 'note')) }}">
                    Edit
                </x-link>
            </div>
            <x-link href="#" x-on:click.prevent="open = open ? false : true"
                x-text="open ? 'Show less' : 'Show more'"></x-link>
        </div>
    </div>
</li> --}}
