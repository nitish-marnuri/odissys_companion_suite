<div>
    @php $interventions = Auth::user()->interventions()->get(); @endphp
    <h2 class="text-xl font-light mb-6">My interventions</h2>
    @if ($interventions->isNotEmpty())
        @foreach ($interventions as $intervention)
            <div class="border-b border-gray-200">
                <div class="flex justify-between items-center space-x-2 my-4">
                    <div class="flex items-center">
                        <x-avatars.intervention :intervention="$intervention" class="mr-4" />
                        <div class="pl-2 flex items-center truncate">
                            <h2 class=" text-xl font-semibold mr-2 truncate">{{ $intervention->name }}</h2>
                        </div>
                    </div>
                    <x-button-link variant="outline" href="{{ route('interventions.show', $intervention) }}"
                        class="max-w-20 text-center w-full sm:w-auto text-sm flex-grow-0">View</x-button-link>
                </div>
            </div>
        @endforeach
    @else
        <x-empty>
            <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
                @svg('heroicon-o-light-bulb', 'size-24 shrink-0 text-indigo-500 mb-4')
                <p class="text-lg mb-2 font-semibold text-gray-700">No interventions found</p>
                <p>Once you have been assigned to an intervention you can access it from here.</p>
            </div>
        </x-empty>
    @endif
</div>
