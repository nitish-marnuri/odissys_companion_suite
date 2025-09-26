@props(['showMessage', 'hideMessage'])

<div x-data="{ expanded: false }" {{ $attributes->merge(['class' => '']) }}>
    <div class="flex items-center -ml-1 text-xs">
        @svg('heroicon-o-information-circle', 'size-5 shrink-0 text-gray-400 mr-1')
        <div>
            <x-link @click.prevent="expanded = true" href="#" x-show="! expanded" style="display: none;">{{ $showMessage }}</x-link>
            <x-link @click.prevent="expanded = false" href="#" x-show="expanded" style="display: none;">{{ $hideMessage }}</x-link>
        </div>
    </div>
    <div x-show="expanded" style="display: none;" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-[-10%]" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300 transform" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-[-10%]">
        {{ $slot }}
    </div>
</div>
