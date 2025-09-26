<x-layout>
    @can('view', Auth::user(), \App\Models\User::class)
        @php

            if ($user == Auth::user()) {
                $breadcrumbs = [
                    'My Profile' => route('users.show', Auth::user()),
                    'Edit' => null,
                ];
            } else {
                $breadcrumbs = ['Users' => route('users.index')];

                if (isset($user)) {
                    $breadcrumbs[$user->name] = route('users.show', $user);
                    $breadcrumbs['Edit'] = '';
                } else {
                    $breadcrumbs['Create'] = '';
                }
            }
        @endphp

        <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumbs" />

        <x-container>
            <div class="w-full lg:w-72">
                <x-heading class="mb-8" title="Edit user" />
                <x-errors class="mb-8" />

                <form method="POST" action="{{ route('users.update', $user) }}" x-data="{ buttonDisabled: false }"
                    x-on:submit="buttonDisabled = true">
                    @csrf
                    @method('PATCH')

                    @can('update-user-type')
                        <x-select name="status" :value="$user->status->value" :data="$statuses" required class="mb-4" />
                        <x-select name="type" :value="$user->type->value" :data="$types" required class="mb-4" />
                    @endcan

                    <x-input name="forename" :value="$user->forename" required />
                    <x-input name="surname" :value="$user->surname" required class="mt-4" />
                    <x-input name="email" :value="$user->email" inputMode="email" required class="mt-4" />

                    <div class="mt-8 flex justify-between">
                        <x-button-link variant="secondary" size="md" :href="route('users.show', $user)">
                            Cancel
                        </x-button-link>
                        <x-button size="md" x-bind:disabled="buttonDisabled"
                            x-text="buttonDisabled ? 'Please wait...' : 'Save'">Save</x-button>
                    </div>
                </form>
            </div>
        </x-container>
    @endcan
</x-layout>
