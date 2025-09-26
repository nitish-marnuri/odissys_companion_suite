@props(['rating'])

@if ($rating < 0)
    <div class="flex justify-center">
        <x-pill variant="error" size="lg" class="size-8">
            {{ $rating }}
        </x-pill>
    </div>
@elseif ($rating > 0)
    <div class="flex justify-center">
        <x-pill variant="success" size="lg" class="size-8">
            +{{ $rating }}
        </x-pill>
    </div>
@else
    <div class="flex justify-center">
        <x-pill variant="secondary" size="lg" class="size-8">
            {{ $rating }}
        </x-pill>
    </div>
@endif
