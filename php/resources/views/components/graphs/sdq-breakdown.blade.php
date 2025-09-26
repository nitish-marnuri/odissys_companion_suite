@props(['questionnaires'])

@php
    $id = 'chart_' . \Illuminate\Support\Str::random();
    $stats = new \App\Support\Data\SdqStats($questionnaires);
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <canvas id="{{ $id }}" class="size-12"></canvas>
</div>

<script>
    addEventListener('load', () => {
        const ctx = document.getElementById(@js($id))
        window.{{ $id }} = new Chart(ctx, @json($stats->getBreakdownGraphData()))
    })
</script>
