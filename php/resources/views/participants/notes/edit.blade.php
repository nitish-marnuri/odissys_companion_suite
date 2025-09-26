<x-layout>
    @php
        $breadcrumbs = [
            $participant->name => route('participants.show', $participant),
            'Notes' => route('participants.show', $participant) . '#notes',
        ];

        if (isset($note)) {
            $breadcrumbs[$note->id] = null;
            $breadcrumbs['Edit'] = '';
        } else {
            $breadcrumbs['Create'] = '';
        }
    @endphp

    <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

    <x-container>
        <div class="w-full lg:w-2/3 xl:w-1/2">
            <div class="sm:flex-auto mb-6">
                <h2 class="text-base font-semibold text-gray-900">
                    {{ isset($note) ? 'Edit note' : 'Create note' }}</h2>
            </div>

            @if (isset($participant) && !isset($note))
                <p class="text-sm/6 text-gray-600 mb-6">
                    This form will create a note for <span class="font-semibold">{{ $participant->name }}</span>.
                </p>
            @endif
            <x-errors class="mt-6" />

            <form class="mt-6" method="POST"
                action="{{ isset($note)
                    ? route('participants.notes.update', compact('participant', 'note'))
                    : route('participants.notes.store', $participant) }}"
                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                @csrf
                @method(isset($note) ? 'PATCH' : 'POST')

                <x-textarea class="mt-4" rows="5" name="text" label="Note" :value="isset($note) ? $note?->text : ''" required />

                <input type="hidden" name="staff" value="{{ Auth::user()->is_staff ? '1' : '0' }}" />
                <div class="mt-8 flex justify-between">
                    <x-button-link variant="secondary" size="md"
                        href="{{ route('participants.show', $participant) . '#notes' }}">
                        Cancel
                    </x-button-link>
                    <x-button size="md" x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                </div>
            </form>
        </div>
    </x-container>
</x-layout>
