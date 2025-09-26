<x-layout>
    @php
        $breadcrumbs = ['Participants' => route('participants.index')];

        if (isset($participant)) {
            $breadcrumbs[$participant->name] = route('participants.show', $participant);
            $breadcrumbs['Edit'] = '';
        } else {
            $breadcrumbs['Create'] = '';
        }

        if (!isset($participant)) {
            $participant = null;
        }
    @endphp
    <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumbs" />

    <x-container>
        @if (session()->pull('participants.updated'))
            <x-alert type="success">Participant updated successfully!</x-alert>
        @elseif(session()->pull('participants.created'))
            <x-alert type="success">Participant created successfully!</x-alert>
        @endif

        <x-progress class="pt-4" :steps="[
            'Participant details',
            'ACEs checklist',
            'Vulnerable behaviours',
            'Challenging behaviours',
            'Desired outcomes',
        ]">
            <div class="w-full lg:w-1/2 mt-8">
                <x-errors />
            </div>

            <form class="mt-8" method="POST"
                action="{{ isset($participant) ? route('participants.update', $participant) : route('participants.store') }}"
                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                @csrf
                @method(isset($participant) ? 'PATCH' : 'POST')
                <div x-show="step == 0" style="display:none;">
                    <div class="w-full lg:w-2/3 xl:w-1/2">
                        <fieldset>
                            <legend>
                                <x-heading class="mb-4" title="Participant details" />
                            </legend>
                            @if (!$selectedSchoolId)
                                <label class="block mt-4 w-full sm:w-72">
                                    <span class="block text-sm/6 font-medium text-gray-900">School</span>

                                    <select
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6"
                                        name="school_id">
                                        <option value="" selected hidden>Please select a school...</option>
                                        @foreach ($schools as $school)
                                            <option value="{{ $school->id }}"
                                                {{ old('school_id', $selectedSchoolId) == $school->id ? 'selected' : '' }}>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </label>
                            @else
                                <x-input name="school" :readonly="true" class="mt-4 w-full sm:w-72"
                                    :value="$selectedSchoolName ?? $participant?->school->name" />
                                <input type="hidden" name="school_id"
                                    value="{{ $selectedSchoolId ?? $participant?->school->id }}">
                            @endif

                            <x-input name="name" required :value="isset($participant) ? $participant->name : ''" class="mt-4 w-full sm:w-72" />

                            @can('update-participant-status')
                                @if (Route::currentRouteName() == 'participants.edit')
                                    <x-select name="status" required class="mt-4 w-40" :data="\App\Models\Participant\Status::labels()"
                                        :value="isset($participant)
                                            ? $participant->status->value
                                            : \App\Models\Participant\Status::Active->value" />
                                @else
                                    <input type="hidden" name="status"
                                        value="{{ isset($participant) ? $participant->status->value : \App\Models\Participant\Status::Active->value }}">
                                @endif
                            @else
                                <input type="hidden" name="status"
                                    value="{{ isset($participant) ? $participant->status->value : \App\Models\Participant\Status::Active->value }}">
                            @endcan

                            <x-input name="dob" label="Date of birth" type="date" :value="isset($participant) ? $participant->dob?->format('Y-m-d') : ''"
                                class="mt-4 w-40 mb-6" />
                            <x-checkbox name="photo_consent" label="Photo consent?" :checked="isset($participant) ? $participant->photo_consent : false"
                                class="mt-4 w-full sm:w-72 border-t border-b border-gray-200" />
                            <x-textarea name="sensitive_areas"
                                label="Please note any areas of sensitivity that should not be discussed until a suitable relationship has been established with the participant"
                                class="mt-12" :value="isset($participant) ? $participant->sensitive_areas : ''" />
                        </fieldset>
                        <div class="mt-8 flex justify-between">
                            @isset($participant)
                                <x-button-link variant="secondary" size="md"
                                    href="{{ route('participants.show', $participant) }}">
                                    Cancel
                                </x-button-link>
                            @else
                                <x-button-link variant="secondary" size="md" href="{{ route('participants.index') }}">
                                    Cancel
                                </x-button-link>
                            @endisset
                            <x-button-link variant="primary" size="md" href="#" x-on:click.prevent="step=1"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Next
                            </x-button-link>
                        </div>
                        @if (Route::currentRouteName() == 'participants.edit')
                            <div class="mt-8 flex justify-end">
                                <x-button size="md" variant="emergency" x-bind:disabled="buttonDisabled"
                                    x-text="buttonDisabled ? 'Please wait...' : 'Finish editing'">
                                    Finish editing
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
                <div x-show="step == 1" style="display:none;">
                    <div class="w-full lg:w-2/3 xl:w-1/2">
                        <fieldset>
                            <legend>
                                <x-heading class="mb-4" title="Adverse childhood experiences" />
                            </legend>
                            <div class="pt-4">
                                <ul class="divide-y divide-gray-200 border-b border-t border-gray-200">
                                    @foreach (config('portal.participants.ace') as $name => $label)
                                        <li class="py-4">
                                            <x-radio :name="$name" :label="$label" :options="\App\Models\Participant\AceOption::labels()"
                                                :value="isset($participant)
                                                    ? $participant->{$name}->value
                                                    : \App\Models\Participant\AceOption::Unknown->value" />
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <x-textarea name="ace_notes" label="If possible, please elaborate on any ACEs"
                                class="mt-12" :value="isset($participant) ? $participant->ace_notes : ''" />
                        </fieldset>
                        <div class="mt-8 flex justify-between">
                            <x-button-link variant="secondary" size="md" href="#" x-on:click.prevent="step=0"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Back
                            </x-button-link>
                            <x-button-link variant="primary" size="md" href="#" x-on:click.prevent="step=2"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Next
                            </x-button-link>
                        </div>
                        @if (Route::currentRouteName() == 'participants.edit')
                            <div class="mt-8 flex justify-end">
                                <x-button size="md" variant="emergency">
                                    Finish editing
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
                <div x-show="step == 3" style="display:none;">
                    <div class="w-full lg:w-2/3 xl:w-1/2">
                        <fieldset>
                            <legend>
                                <x-heading class="mb-4" title="Challenging behaviours" />
                            </legend>
                            <div class="mt-4 divide-y divide-gray-200 border-b border-t border-gray-200">
                                @foreach (config('portal.participants.behaviours') as $name => $label)
                                    <x-checkbox :name="$name" :label="$label" :checked="isset($participant) ? $participant->{$name} : false" />
                                @endforeach
                            </div>
                        </fieldset>

                        <x-textarea name="behaviour_notes" label="Please elaborate on any challenging behaviours"
                            class="mt-12" :value="isset($participant) ? $participant->behaviour_notes : ''" />
                        <div class="mt-8 flex justify-between">
                            <x-button-link variant="secondary" size="md" href="#" x-on:click.prevent="step=2"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Back
                            </x-button-link>
                            <x-button-link variant="primary" size="md" href="#"
                                x-on:click.prevent="step=4"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Next
                            </x-button-link>
                        </div>
                        @if (Route::currentRouteName() == 'participants.edit')
                            <div class="mt-8 flex justify-end">
                                <x-button size="md" variant="emergency">
                                    Finish editing
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
                <div x-show="step == 2" style="display:none;">
                    <div class="w-full lg:w-2/3 xl:w-1/2">
                        <fieldset>
                            <legend>
                                <x-heading class="mb-4" title="Vulnerable behaviours" />
                            </legend>
                            <div class="mt-4 divide-y divide-gray-200 border-b border-t border-gray-200">
                                @foreach (config('portal.participants.vulnerabilities') as $name => $label)
                                    <x-checkbox :name="$name" :label="$label" :checked="isset($participant) ? $participant->{$name} : false" />
                                @endforeach
                            </div>
                        </fieldset>

                        <x-textarea name="vuln_notes" label="Please elaborate on any vulnerabilities" class="mt-12"
                            :value="isset($participant) ? $participant->vuln_notes : ''" />

                        <div class="mt-8 flex justify-between">
                            <x-button-link variant="secondary" size="md" href="#"
                                x-on:click.prevent="step=1"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Back
                            </x-button-link>
                            <x-button-link variant="primary" size="md" href="#"
                                x-on:click.prevent="step=3"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Next
                            </x-button-link>
                        </div>
                        @if (Route::currentRouteName() == 'participants.edit')
                            <div class="mt-8 flex justify-end">
                                <x-button size="md" variant="emergency">
                                    Finish editing
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
                <div x-show="step == 4" style="display:none;">
                    <div class="w-full lg:w-2/3 xl:w-1/2">
                        <fieldset>
                            <legend>
                                <x-heading class="mb-4" title="Desired outcomes" />
                            </legend>
                            <div class="mt-4 divide-y divide-gray-200 border-b border-t border-gray-200">
                                @foreach (config('portal.participants.outcomes') as $name => $label)
                                    <x-checkbox :name="$name" :label="$label" :checked="isset($participant) ? $participant->{$name} : false" />
                                @endforeach
                            </div>
                        </fieldset>

                        <x-textarea name="outcome_notes" label="Please detail any other outcomes" class="mt-12"
                            :value="isset($participant) ? $participant->outcome_notes : ''" />
                        <div class="mt-8 flex justify-between">
                            <x-button-link variant="secondary" size="md" href="#"
                                x-on:click.prevent="step=3"
                                x-on:click="window.scrollTo({top: 0, behavior: 'smooth'})">
                                Back
                            </x-button-link>
                            <x-button variant="primary" size="md" x-bind:disabled="buttonDisabled"
                                x-text="buttonDisabled ? 'Please wait...' : 'Submit'">
                                Submit
                            </x-button>
                        </div>
                    </div>
                </div>
            </form>
        </x-progress>
    </x-container>
</x-layout>
