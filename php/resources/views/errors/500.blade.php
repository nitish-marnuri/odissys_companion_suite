<x-layout>
    <div class="grid min-h-full place-items-center bg-white px-6 py-24 sm:py-32 lg:px-8">
        <div class="text-center">
            <p class="flex flex-col items-center justify-center text-base font-semibold text-indigo-600 mb-12">
                @svg('heroicon-o-bug-ant', ['class' => 'size-32 shrink-0'])
            </p>
            <h1 class="mt-4 text-balance text-5xl font-semibold tracking-tight text-gray-900 sm:text-7xl">Unexpected
                Error</h1>
            <p class="mt-6 text-pretty text-lg font-medium text-gray-500 sm:text-xl/8">Well this never usually happens...
            </p>
            <p class="mt-6 text-pretty text-sm font-medium text-gray-500">If you are able to contact your administrator
                and describe the steps needed to recreate this error it will help us find and fix the issue that bit
                faster.</p>
            <div class="mt-10 flex justify-center items-center space-x-4">
                <x-button-link variant="secondary" href="{{ url()->previous() }}">Back to Prevous page</x-button-link>
                <x-button-link href="/">Go to dashboard</x-button-link>
            </div>
        </div>
    </div>
</x-layout>
