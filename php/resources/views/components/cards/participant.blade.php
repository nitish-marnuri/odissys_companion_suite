@props(['options', 'participant', 'hideSchool' => false])

<li class="rounded-lg bg-white border-2 border-gray-200 shadow-sm">
    <div class="flex w-full items-center justify-between space-x-4 px-4 py-1 rounded-lg bg-gray-50">
        <x-avatars.participant :participant="$participant" ring class="my-2"/>
        <div class="flex-1 truncate">
            <div class="flex items-center space-x-2">
                <h3 class="text-md font-medium text-gray-900">
                    <x-link :href="route('participants.show', $participant)">{{ $participant->name }}</x-link>
                </h3>
                <x-badge variant="{{ $participant->status->label() == 'Active' ? 'success' : 'primary' }}">
                    {{ $participant->status->label() }}
                </x-badge>
            </div>
            @unless ($hideSchool)
                <p class="text-xs text-gray-500 mt-1">
                    {{ $participant->school->name }}
                </p>
            @endunless
        </div>
        <x-popup-menu :options="$options" button-styles="py-4 pl-1 pr-0" icon-styles="text-gray-900" />
    </div>
</li>
