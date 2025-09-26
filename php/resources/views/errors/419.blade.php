<x-layout>
    <div class="grid min-h-full place-items-center bg-white px-6 py-24 sm:py-32 lg:px-8">
        <div class="text-center">
            <p class="flex flex-col items-center justify-center text-base font-semibold text-indigo-600 mb-12">
                @svg('heroicon-o-clock', ['class' => 'size-32 shrink-0'])
            </p>
            <h1 class="mt-4 text-balance text-5xl font-semibold tracking-tight text-gray-900 sm:text-7xl">Tick Tock</h1>
            <p class="mt-6 text-pretty text-lg font-medium text-gray-500 sm:text-xl/8">Looks like your time ran out on this page.</p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
            <div class="mt-10 flex justify-center items-center space-x-4">
                <x-button-link variant="secondary" href="{{ url()->previous() }}">Back to Prevous page</x-button-link>
                <x-button-link href="/">Go to dashboard</x-button-link>
            </div>
        </div>
    </div>
</x-layout>
