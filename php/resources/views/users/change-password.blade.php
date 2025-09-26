<x-layout>
    @php
        $itsMe = $user == Auth::user();

        if ($itsMe) {
            $breadcrumbs = [
                'My Profile' => route('users.show', Auth::user()),
                'Change password' => null,
            ];
        } else {
            $breadcrumbs = [
                'Users' => route('users.index'),
                $user->name => route('users.show', $user),
                'Change password' => null,
            ];
        }
    @endphp

    <x-breadcrumbs class="mb-4" :breadcrumbs="$breadcrumbs" />

    <x-container>
        <div class="w-full lg:w-1/3">
            <x-heading class="mb-8" title="Change password" />
            <x-errors class="mb-8" />

            <form method="POST" action="{{ route('users.change-password', $user) }}" x-data="{ buttonDisabled: false }"
                x-on:submit="buttonDisabled = true">
                @csrf

                @if ($itsMe || ! Auth::user()->is_admin)
                    <x-input name="current_password" label="Current password" inputMode="password" type="password"
                        required class="mt-4" />
                @endif
                <x-input name="new_password" label="New password" inputMode="password" type="password" noAutoComplete
                    required class="mt-4" />
                <x-input name="new_password_confirmation" label="Confirm new password" inputMode="password"
                    type="password" noAutoComplete required class="mt-4" />

                <div class="mt-8 flex justify-between">
                    <x-button-link variant="secondary" size="md" :href="route('users.show', $user)">
                        Cancel
                    </x-button-link>
                    <x-button size="md" x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                </div>
            </form>
        </div>
    </x-container>
</x-layout>
