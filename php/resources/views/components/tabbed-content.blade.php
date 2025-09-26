@props(['tab'])

<div class=" px-0 mt-6" x-show="tab == '{{ $tab }}'" style="display:none;" x-cloak
    x-transition:enter.duration.300ms>
    <div class="mt-4">
        {{ $slot }}
    </div>
</div>
