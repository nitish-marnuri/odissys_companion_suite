<x-layout>
    <x-breadcrumbs class="" :breadcrumbs="['Users' => route('users.index'), 'Invite' => null]" />

    <x-container>
        <div class="w-full lg:w-1/3">
            <x-heading class="mb-8" title="Invite user" />
            <x-errors class="mb-8" />

            <form method="POST" action="{{ route('users.store') }}" x-data="{ buttonDisabled: false }"
                x-on:submit="buttonDisabled = true">
                @csrf

                <x-select name="type" label="Role" class="w-full" :data="$types" value="practitioner" required />

                <x-input name="forename" class="mt-4 w-full" required />
                <x-input name="surname" class="mt-4 w-full" required />
                <x-input name="email" label="Email address" inputMode="email" class="mt-4 w-full" required />

                <div class="flex justify-end mt-8">
                    <x-button size="md" x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                </div>
            </form>
        </div>
    </x-container>
</x-layout>
