<div class="flex flex-col space-y-4">
    <label class="block">
        <span class="flex items-center text-sm/6 font-medium text-gray-900">
            <span>School</span>
            <span class="ml-1 text-red-500 font-bold">*</span>
        </span>

        <select wire:model="schoolId" wire:change="fetchParticipants" name="school_id"
            class="block w-full sm:w-72 rounded-md bg-white px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6"
            required>
            <option value="" selected hidden>Please select a school...</option>
            @foreach ($schools as $school)
                <option value="{{ $school->id }}">
                    {{ $school->name }}
                </option>
            @endforeach
        </select>
    </label>

    @if ($schoolId > 0)
        @if ($this->participants && $this->participants->isNotEmpty())
            <div>
                <span class="flex items-center text-sm/6 font-medium text-gray-900">
                    <span>Participant</span>
                    <span class="ml-1 text-red-500 font-bold">*</span>
                </span>
                <select
                    class="block w-full sm:w-72 rounded-md bg-white px-3 py-1.5 font-normal text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6"
                    name="participant_id" required>
                    <option value="" selected hidden>Please select a participant...</option>
                    @foreach ($this->participants as $participant)
                        <option value="{{ $participant->id }}"
                            {{ $selectedParticipant?->id === $participant->id ? 'selected' : '' }}>
                            {{ $participant->name }}
                        </option>
                    @endforeach
                </select>
                </label>
            </div>
        @else
            <x-alert class="mt-4" type="error">
                No participants found
            </x-alert>
        @endif
    @endif
</div>
