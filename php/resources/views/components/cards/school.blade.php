@props(['school'])

<li
    class="relative col-span-1 flex flex-col items-centerdivide-y divide-gray-200 rounded-lg bg-white sm:text-center shadow-md border-2 border-gray-200">
    <div class="flex flex-1 flex-row sm:flex-col justify-start items-center p-4 bg-gray-50 rounded-lg">
        {{-- <div class="absolute sm:top-4 sm:right-4 top-2 right-2 z-20">
            @if ($school->status->label() == 'Active')
                <div class="rounded-full bg-green-300 w-3 h-3 ">
                    <div class="z-30 blur-sm rounded-full bg-green-500 w-3 h-3"></div>
                </div>
            @else
                <div class="rounded-full bg-gray-300 w-3 h-3 shadow-inner shadow-gray-400"></div>
            @endif
        </div> --}}
        <div class="shrink-0 mr-4 sm:mr-0">
            @if ($school->logo)
                <img src="{{ '/storage/' . $school->logo }}" alt="{{ $school->name }}"
                    class="mx-auto border-2 border-gray-200 flex justify-center items-center size-12 sm:size-24 aspect-square rounded-full text-4xl" />
            @else
                <div
                    class="mx-auto border-2 border-gray-200 flex font-light justify-center items-center size-12 sm:size-24 aspect-square rounded-full bg-indigo-600 text-white text-lg sm:text-4xl m:text-4xl">
                    {{ $school->initials() }}
                </div>
            @endif
        </div>
        <div class="sm:mx-auto" style="max-width: 80%;">
            <div class="flex items-center sm:justify-center space-x-1">
                @if ($school->subscribed)
                    <x-subscribed-badge class="sm:mt-4 -ml-1 sm:-ml-0"/>
                @endif
                <h3 class="sm:mt-4 text-xl font-medium text-gray-900 truncate">{{ $school->name }}</h3>
            </div>
            <dl class="mt-1 flex grow flex-col justify-between">
                <dt class="sr-only">Address</dt>
                <dd class="text-xs text-gray-500 truncate">{{ implode(', ', $school->splitAddress()) }}</dd>
            </dl>
        </div>
    </div>
    <div>
        <div class="flex divide-x divide-gray-200 border-t border-gray-200">
            <div class="flex w-0 flex-1">
                <x-link href="{{ route('schools.show', $school) }}"
                    class="relative inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-br-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-eye', 'size-5 shrink-0 text-gray-400')
                    View
                </x-link>
            </div>
            <div class="-ml-px flex w-0 flex-1">
                <x-link href="mailto:{{ $school->mailTo() }}"
                    class="relative -mr-px inline-flex w-0 flex-1 items-center justify-center gap-x-3 rounded-bl-lg border border-transparent py-3 text-sm">
                    @svg('heroicon-o-envelope', 'size-5 shrink-0 text-gray-400')
                    Email
                </x-link>
            </div>
        </div>
    </div>
</li>
