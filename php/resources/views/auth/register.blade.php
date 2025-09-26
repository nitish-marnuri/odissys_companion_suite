{{-- <x-guest-layout>
    @isset($invite)
        <x-container class="max-w-md">
            <p class="text-gray-700">Please register for a {{ config('app.name') }} account below.</p>

            <x-errors class="mt-6"/>

            <form class="mt-6" method="POST" action="{{ route('register', $invite->token) }}">
                @csrf

                <x-input name="email" :value="$invite->email" readonly/>
                <x-input name="forename" :value="$invite->forename" class="mt-4" readonly/>
                <x-input name="surname" :value="$invite->surname" class="mt-4" readonly/>

                <x-input name="password" type="password" class="mt-4" required/>
                <x-input name="password_confirmation" label="Confirm Password" type="password" class="mt-4" required/>

                <x-button class="mt-6">Register</x-button>
            </form>
        </x-container>
    @else
        <x-container>
            <p class="text-gray-700">This registration link is invalid or has expired. Please request an new one.</p>
        </x-container>
    @endisset
</x-guest-layout> --}}


<x-guest-layout>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        @isset($invite)
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img class="mx-auto h-20 w-auto" src="/img/odissys-logo-black.svg" alt="Odissys">
                <h2 class="mt-10 text-2xl/9 font-bold tracking-tight text-gray-900">Account Registration</h2>
                <p class="text-gray-700">Please complete your ODISSYS registration.</p>
            </div>

            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <x-errors class="mb-6" />
                <form class="space-y-4" method="POST" action="{{ route('register', $invite->token) }}">
                    <x-input name="email" :value="$invite->email" readonly />
                    <x-input name="forename" :value="$invite->forename" class="mt-4" readonly />
                    <x-input name="surname" :value="$invite->surname" class="mt-4" readonly />

                    <x-input name="password" type="password" class="mt-4" required />
                    <x-input name="password_confirmation" label="Confirm Password" type="password" class="mt-4"
                        required />

                    <div>
                        <button type="submit"
                            class="flex w-full justify-center mt-8 rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Submit</button>
                    </div>
                    @csrf
                </form>
            </div>
        </div>
    @else
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img class="mx-auto h-20 w-auto" src="/img/odissys-logo-black.svg" alt="Odissys">
            <h2 class="mt-10 text-2xl/9 font-bold tracking-tight text-gray-900">Invalid Registration</h2>
            <p class="text-gray-700 mt-12">This registration link is invalid or has expired. Please contact your ODISSYS
                administrator
                to request an new one.</p>
        </div>
    @endisset

</x-guest-layout>
