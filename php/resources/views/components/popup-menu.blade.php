@props(['options', 'buttonStyles' => '', 'iconStyles' => 'text-white', 'icon' => 'heroicon-o-ellipsis-horizontal', 'iconText' => false])

<div x-data="{ open: false }" class="relative ml-auto">
    <div class="flex justify-end items-center gap-x-2">
        @if ($iconText)
            <span class="text-sm text-white">{{ $iconText }}</span>
        @endif
        <button @click="open = ! open" @click.away="{{ 'open' }} = false" type="button" type="button"
            class="{{ 'block '.$buttonStyles }}" aria-expanded="false" aria-haspopup="true">
            <span class="sr-only">Open options</span>
            @svg($icon, 'size-8 shrink-0 '.$iconStyles)
        </button>
    </div>
    <div x-show="open" style="display:none;" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-50 -mt-2 text-left origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none"
        role="menu" aria-orientation="vertical" tabindex="-1">
        @foreach ($options as $key => $value)
            <a href="{{ $value }}" class="block whitespace-nowrap px-3 py-1 text-sm/6 text-gray-900 hover:bg-indigo-100"
                role="menuitem" tabindex="-1">{{ $key }}</a>
        @endforeach
    </div>
</div>
