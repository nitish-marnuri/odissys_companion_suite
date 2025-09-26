@props(['messages' => [], 'type'])

@php
    $classes = [
        'error' => 'bg-red-50 text-red-700',
        'success' => 'bg-green-50 text-green-700',
        'warning' => 'bg-yellow-50 text-yellow-700',
        'info' => 'bg-blue-50 text-blue-700',
    ][$type];
@endphp

<div {{ $attributes->merge(['class' => 'p-4 rounded-md shadow-md text-sm font-medium flex items-center ' . $classes]) }}>

    @if ($type == 'warning')
        @svg('heroicon-s-exclamation-triangle', 'size-6 shrink-0 text-yellow-400 mr-4')
    @elseif ($type == 'error')
        @svg('heroicon-s-x-circle', 'size-6 shrink-0 text-red-400 mr-4')
    @elseif ($type == 'info')
        @svg('heroicon-s-information-circle', 'size-6 shrink-0 text-blue-400 mr-4')
    @else
        @svg('heroicon-s-check-circle', 'size-6 shrink-0 text-green-400 mr-4')
    @endif


    <div class="flex flex-col space-y-2">
        @foreach ($messages as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>

    {{ $slot }}
</div>
