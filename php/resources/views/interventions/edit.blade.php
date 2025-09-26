<x-layout>

    @can('viewAny', Auth::User(), \App\Models\School::class)
        @php
            $breadcrumbs = ['Interventions' => route('interventions.index')];

            if (isset($intervention)) {
                $breadcrumbs[$intervention->name] = route('interventions.show', $intervention);
                $breadcrumbs['Edit'] = '';
            } else {
                $breadcrumbs['Create'] = '';
            }
        @endphp
        <x-breadcrumbs class="mb-8" :breadcrumbs="$breadcrumbs" />

        <x-container>
            <div class="w-full lg:w-2/3 xl:w-1/3">
                <x-heading class="mb-8" title="{{ isset($intervention) ? 'Edit intervention' : 'Create intervention' }}" />
                <x-errors class="mt-8" />

                @if (session()->pull('interventions.updated'))
                    <x-alert type="success">Intervention updated successfully!</x-alert>
                @elseif(session()->pull('interventions.created'))
                    <x-alert type="success">Intervention created successfully!</x-alert>
                @endif

                <form class="mt-6" method="POST"
                    action="{{ isset($intervention) ? route('interventions.update', $intervention) : route('interventions.store') }}"
                    x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                    @csrf
                    @method(isset($intervention) ? 'PATCH' : 'POST')

                    <x-input name="name" :value="isset($intervention) ? $intervention->name : ''" required />
                    <x-input name="website" :value="isset($intervention) ? $intervention->website : ''" class="mt-4" />
                    <x-textarea name="description" :value="isset($intervention) ? $intervention->description : ''" class="mt-4" />
                    <x-textarea
                        label="Please add a comma seperated list of labels that describe this intervention. For example: 'Mental Health, Wellbeing, Counselling'"
                        name="labels" :value="isset($intervention) ? $intervention->labels : ''" class="mt-4" />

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
