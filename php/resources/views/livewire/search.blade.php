<div class="z-50 container mx-auto">
<div class="z-50 grid flex-1 grid-cols-1">
    <input wire:model="query" type="search" name="search" aria-label="Search"
        style="height:3.7rem"
        class="z-50 col-start-1 row-start-1 block size-full bg-white pl-8 text-base text-gray-900 outline outline-white placeholder:text-gray-400 sm:text-sm/6"
        placeholder="Search">
    <svg class="z-50 ml-1.5 pointer-events-none col-start-1 row-start-1 size-5 self-center text-gray-400" viewBox="0 0 20 20"
        fill="currentColor" aria-hidden="true" data-slot="icon">
        <path fill-rule="evenodd"
            d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z"
            clip-rule="evenodd" />
    </svg>

    @if($query)
        <button class="absolute top-2 right-2 xl:right-12 z-50 rounded-full p-2 text-gray-500 hover:text-red-500 bg-white hover:bg-gray-200 transition-colors duration-75"
                wire:click="clear">
            <x-heroicon-o-x-circle class="size-6 shrink-0"/>
        </button>
    @endif

    @if (!empty($results))
        <div class="z-50 bg-white shadow-xl max-h-72 overflow-y-scroll [&::-webkit-scrollbar]:w-3
    [&::-webkit-scrollbar-track]:bg-gray-100
    [&::-webkit-scrollbar-thumb]:bg-gray-300
    [&::-webkit-scrollbar-thumb]:rounded-full">
            <ul class="mt-4 space-y-2 pb-4 ">
                @foreach ($results as $result)
                    <li class="px-4">
                        <a href="{{ $result->href }}"
                            class="flex items-center py-2 px-1 rounded hover:bg-indigo-100 transition-colors duration-75">
                            @svg($result->icon, 'size-5 shrink-0 text-gray-500')
                            <span class="ml-2 text-gray-500 text-sm">{{ $result->type }}</span>
                            <span class="ml-2 text-gray-900 font-semibold text-sm">{{ $result->text }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
</div>
