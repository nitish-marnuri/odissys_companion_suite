@props(['intervention'])

<li
    class="col-span-1 flex flex-col divide-y divide-gray-200 rounded-lg bg-white sm:text-center shadow-md border-2 border-gray-200">
    <div class="flex flex-1 flex-row sm:flex-col items-center justify-start p-4 bg-gray-50 rounded-lg">
        <div class="shrink-0 mr-4 sm:mr-0">
            @if ($intervention->logo)
                <img src="{{ '/storage/' . $intervention->logo }}" alt="{{ $intervention->name }}"
                    class="border-2 border-gray-200 flex justify-center items-center size-12 sm:size-24 aspect-square rounded-full text-4xl" />
            @else
                <div
                    class="border-2 border-gray-200 flex justify-center items-center size-12 sm:size-24 aspect-square rounded-full bg-yellow-500 text-white text-lg sm:text-4xl m:text-4xl">
                    {{ $intervention->initials() }}
                </div>
            @endif
        </div>
        <div class="truncate sm:mx-auto w-full">
            <h3 class="sm:mt-4 text-xl font-medium text-gray-900 truncate">{{ $intervention->name }}</h3>

            @if ($intervention->labels)
                <p class="text-xs text-gray-500 truncate">{{ $intervention->labels }}</p>
            @endif
        </div>
    </div>
    <div>
        <div class="flex divide-x divide-gray-200">
            <div class="flex w-0 flex-1">
                <x-link href="{{ route('interventions.show', $intervention) }}"
                    class="relative inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-br-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-eye', 'size-5 shrink-0 text-gray-400')
                    View profile
                </x-link>
            </div>
            <div class="-ml-px flex w-0 flex-1">
                <x-link href="http://{{ $intervention->website }}" target="_blank"
                    class="relative -mr-px inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-bl-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-arrow-top-right-on-square', 'size-5 shrink-0 text-gray-400')
                    Website
                </x-link>
            </div>
        </div>
    </div>
</li>
