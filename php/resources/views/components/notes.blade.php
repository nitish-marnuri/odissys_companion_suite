@props(['notes', 'participant'])

<div>
    @if (session()->pull('notes.updated'))
        <x-alert type="success" class="mb-8">Note updated successfully!</x-alert>
    @elseif(session()->pull('notes.created'))
        <x-alert type="success" class="mb-8">Note added successfully!</x-alert>
    @endif

    <div class="flex justify-between items-center mb-8">
        <x-heading title="Notes" />
        <x-button-link :href="route('participants.notes.create', $participant)">
            Create new
        </x-button-link>
    </div>

    <x-pagination-tracker :collection="$notes" />
    @if ($notes->isNotEmpty())
        <ul role="list" class="border-t-2 border-indigo-600">
            @foreach ($notes as $note)
                <x-note :note="$note" />
            @endforeach
        </ul>
    @else
        <x-empty class="mt-6">
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-pencil-square', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No notes found</p>
                <p>Once a note has been created it can be accessed from here.</p>
            </div>
        </x-empty>
    @endif
    <x-pagination-controls :collection="$notes" />
</div>
