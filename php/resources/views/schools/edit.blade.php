<x-layout>

    @can('viewAny', \App\Models\School::class)
        @php
            $breadcrumbs = ['Schools' => route('schools.index')];

            if (isset($school)) {
                $breadcrumbs[$school->name] = route('schools.show', $school);
                $breadcrumbs['Edit'] = '';
            } else {
                $breadcrumbs['Create'] = '';
            }
        @endphp
        <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

        <x-container>
            <div class="w-full lg:w-2/3 xl:w-1/3">
                <x-heading class="mb-8" title="{{ isset($school) ? 'Edit school' : 'Create school' }}" />
                <x-errors class="mt-8" />

                @if (session()->pull('schools.updated'))
                    <x-alert type="success">School updated successfully!</x-alert>
                @elseif(session()->pull('schools.created'))
                    <x-alert type="success">School created successfully!</x-alert>
                @endif

                <form class="mt-6" method="POST"
                    action="{{ isset($school) ? route('schools.update', $school) : route('schools.store') }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($school) ? 'PATCH' : 'POST')

                    @if (Auth::user()->is_admin)
                        <x-heading title="Account" class="mt-4" />
                        <x-select name="status" :value="isset($school) ? $school->status?->value : ''" :data="$status" required class="mt-4" />
                        <x-checkbox name="subscribed" label="Subscribed?" :checked="isset($school) ? $school->subscribed : false"
                            class="border-t border-b border-gray-200 mt-8 mb-12" />
                    @endif

                    <x-heading title="Contact details" class="mt-4" />
                    <x-input name="name" :value="isset($school) ? $school->name : ''" required class="mt-4" />
                    <x-input name="school_number" type="tel" label="School number" :value="isset($school) ? $school->school_number : ''" class="mt-4" />
                    <x-input label="Email" name="emails" type="email" rows="2" :value="isset($school) ? $school?->emails : ''" class="mt-4"
                        required />
                    <x-input name="telephone" type="tel" :value="isset($school) ? $school->telephone : ''" class="mt-4" />
                    <x-textarea name="address" :value="isset($school) ? $school?->address : ''" class="mt-4" required />
                    <x-input name="postcode" :value="isset($school) ? $school?->postcode : ''" class="mt-4 w-32" required />

                    <x-heading title="Additional information" class="mt-12 mb-4" />

                    <x-select name="sector" :value="isset($school) ? $school->sector?->value : ''" :data="$sectors" default="Please select an option"
                        class="mt-4" />
                    <x-select name="type" label="School type" :value="isset($school) ? $school->type?->value : ''" default="Please select an option"
                        :data="$types" class="mt-4" />
                    <x-select name="medium" label="Medium" :value="isset($school) ? $school->medium?->value : ''" default="Please select an option"
                        :data="$mediums" class="mt-4" />
                    <x-input name="website" :value="isset($school) ? $school->website : ''" class="mt-4" />

                    <x-input name="local_authority" placeholder="e.g. Cardiff" label="Local authority" :value="isset($school) ? $school->local_authority : ''"
                        class="mt-4" />
                    <x-input name="religious_charter" label="Religious charter" :value="isset($school) ? $school->religious_charter : ''" class="mt-4" />
                    <x-checkbox name="aln" label="ALN school?" :checked="isset($school) ? $school->aln : false"
                        class="border-b border-t border-gray-200 mt-8" />

                    <div class="mt-8 flex justify-between">
                        <x-button-link variant="secondary" size="md" href="{{ url()->previous() }}">
                            Cancel
                        </x-button-link>
                        <x-button size="md" x-bind:disabled="buttonDisabled"
                            x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                    </div>
                </form>
            </div>
        </x-container>

    @endcan
</x-layout>
