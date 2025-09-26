@props(['note'])

<div class="border-b border-gray-200 pb-4">
    <div class="flex flex-wrap justify-between items-center text-sm pt-4">
        <div class="flex items-center gap-x-2">
            <div
                class="flex justify-center items-center z-30 size-6 shrink-0 text-xs rounded-full bg-teal-500 text-white">
                <div>{{ $note->createdBy->initials() }}</div>
            </div>
            <x-link href="{{ route('users.show', $note->createdBy()->first()) }}">
                {{ $note->createdBy()->first()->name }}
            </x-link>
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
        {{ $note->text }}
    </p>
</div>
