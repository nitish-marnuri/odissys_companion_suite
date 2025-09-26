@props(['questionnaires', 'abridged' => false])

@php
    $id = 'chart_' . \Illuminate\Support\Str::random();
    $stats = new \App\Support\Data\ScwsStats($questionnaires);
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <x-collapsible-info class="mb-8 text-sm" showMessage="What is the SCWBS?" hideMessage="Hide details">
        <div class="mt-4 text-gray-800 space-y-4 px-2">
            <p>
                The Stirling Children’s Well-being Scale (SCWBS) was developed by the Stirling Council Educational
                Psychology Service (UK) as a holistic, positively worded measure of emotional and psychological
                well-being in children, it consists of 12 items measuring emotional and psychological wellbeing and 3
                items forming a social desirability sub-scale. The questions provide a short and easy to administer
                scale, drawing on current theories of well-being and Positive Psychology, with the aim to provide a
                means of measuring the effectiveness of interventions and projects designed to promote children’s
                well-being and emotional development.
            </p>

            <p>
                The scale is founded on a positive psychological perspective measuring positive aspects of wellbeing
                as opposed to a deficit-based mental health model.
            </p>

            <ul class="list-disc ml-5">
                <li>Each item is scored 1 to 5.</li>
                <li>The minimum for the scale is 12 and the maximum 60.</li>
                <li>Currently the mean average score is 44 with 50% of all respondents scoring within the range of 39
                    and 48.</li>
            </ul>

            <h3 class="font-semibold">The Social Desirability Sub Section</h3>

            <p>
                Social Desirability is observed when participants provide answers that they think gives a desirable
                result (what they feel the researchers want to hear or what they feel will have a desirable impact).
            </p>

            <p>
                This section is made up of three questions; On a scale from 1 (Never) to 5 (Always);
                How often have you;
            </p>

            <ul class="list-disc ml-5">
                <li>Told the truth recently?</li>
                <li>Liked everyone you have met recently?</li>
                <li>Shared with others recently?</li>
            </ul>

            <p>
                Any participants measuring 3 or 14-15 on the social desirability sub-scale are likely to be answering
                the questions with a response set or giving socially desirable responses, as such their scores on
                the wellbeing scale should be treated with caution (These are marked on the graph with a red 'x').
            </p>
        </div>
    </x-collapsible-info>

    <canvas id="{{ $id }}" class="size-12"></canvas>
    <p class="text-xs text-gray-500 mt-2">
        * National average (Total score).
    </p>
</div>

<script>
    addEventListener('load', () => {
        const ctx = document.getElementById(@js($id))
        window.{{ $id }} = new Chart(ctx, @json($stats->getGraphData(abridged: $abridged)))
    })
</script>
