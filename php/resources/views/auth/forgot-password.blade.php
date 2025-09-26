<x-guest-layout>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">

        <x-errors class="mb-6" />
        @if (session()->pull('submitted'))
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img class="mx-auto h-20 w-auto" src="/img/odissys-logo-black.svg" alt="Odissys">
            </div>
            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <p class="mb-6 text-center text-sm/6 text-gray-700">
                    Thank you for requesting a password reset. <br />If the email address you provided is linked to an
                    ODISSYS account, you will receive an email with instructions on how to reset your password.
                </p>
                <x-button-link href="{{ route('login') }}" size="md"
                    class="mt-12 flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Back
                    to
                    sign in</x-button-link>
            </div>
        @else
            <div class="sm:mx-auto sm:w-full sm:max-w-sm">
                <img class="mx-auto h-20 w-auto" src="/img/odissys-logo-black.svg" alt="Odissys">
                <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Forgotten your
                    password?<br />No problem.</h2>
                <p class="mt-2 text-center text-sm/6 text-gray-700">Enter the email address linked to your ODISSYS
                    account
                    and we'll send you a link to reset it.</p>
            </div>
            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
                <form action="{{ route('password-reset.send') }}" method="POST" x-data="{ buttonDisabled: false }"
                    x-on:submit="buttonDisabled = true">
                    <div>
                        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" autocomplete="email" required
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                        </div>
                    </div>

                    <x-button type="submit" size="md"
                        class="mt-12 flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        x-bind:disabled="buttonDisabled"
                        x-text="buttonDisabled ? 'Please wait...' : 'Submit'">Submit</x-button>
                    @csrf
                </form>
                <x-button-link variant="secondary" href="{{ route('login') }}"
                    class="w-full mt-4 text-center font-semibold">Back to sign in</x-button-link>
            </div>
        @endif
    </div>

</x-guest-layout>
