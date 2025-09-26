@props(['type'])

<x-empty class="mt-6">
    <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
        @svg('heroicon-s-check-badge', 'size-24 shrink-0 text-sky-500 mb-4')
        <p class="text-lg mb-2 font-semibold text-gray-700">Subscription required</p>
        <p class="mb-4">An ODISSYS subscription is required to create a {{ $type }}.</p>
        <div class="flex justify-center items-center space-x-4">
            <x-button-link variant="secondary" href="{{ url()->previous() }}">Go back</x-button-link>
            <x-button-link href="https://odissys.com/how-to-join-us/" target="_blank">
                Find out more
            </x-button-link>
        </div>
    </div>
</x-empty>
