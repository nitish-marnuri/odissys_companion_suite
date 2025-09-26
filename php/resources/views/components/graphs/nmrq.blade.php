@props(['questionnaires'])

@php
    $id = 'chart_' . \Illuminate\Support\Str::random();
    $stats = new \App\Support\Data\NmrqStats($questionnaires);
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <x-collapsible-info class="mb-8 text-sm" showMessage="What is the NMRQ?" hideMessage="Hide details">
        <div class="mt-4 text-gray-800 space-y-4 px-2">
            <p>The Nicholson McBride Resilience Questionnaire (NMRQ) is a 12-question survey that measures a person's
                resilience.
                It uses a five-point Likert scale to assess how strongly a person agrees or disagrees with each
                statement.
                The NMRQ has been used in studies to measure resilience in children and university students.
            </p>
            <h3 class="font-semibold">How it works</h3>
            <p>The NMRQ is a self-administered questionnaire.
                Each question is scored on a scale of 1–5, with 1 being "strongly disagree" and 5 being "strongly
                agree".
                The total score is calculated by adding up the scores for each question.
                The total score indicates the level of resilience, with higher scores indicating greater resilience.
            </p>
            <h3 class="font-semibold">What it measures</h3>
            <p>The NMRQ measures a person's ability to deal with challenges and adapt to adversity.
                It can help identify areas where a person may need to improve their resilience.
            </p>
            <h3 class="font-semibold">What the scores mean</h3>

            <ul class="list-disc ml-5">
                <li>A score of 0–37 indicates developing resilience.</li>
                <li>A score of 38–43 indicates established resilience.</li>
                <li>A score of 44–48 indicates strong resilience.</li>
                <li>A score of 49–60 indicates exceptional resilience.</li>
            </ul>
        </div>
    </x-collapsible-info>

    <canvas id="{{ $id }}" class="size-12"></canvas>
</div>

<script>
    addEventListener('load', () => {
        const ctx = document.getElementById(@js($id))
        window.{{ $id }} = new Chart(ctx, @json($stats->getGraphData()))
    })
</script>
