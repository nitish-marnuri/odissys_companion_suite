@props(['questionnaires'])

@php
    $id = 'chart_' . \Illuminate\Support\Str::random();
    $stats = new \App\Support\Data\SdqStats($questionnaires);
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <x-collapsible-info class="mb-8 text-sm" showMessage="What is the SDQ?" hideMessage="Hide details">
        <div class="mt-4 text-gray-800 space-y-4 px-2">
            <p>
                The SDQ provides average or normative scores based on a large sample of children. These averages can
                vary slightly depending on the population group (age, gender, cultural background).
            </p>

            <p>
                Below are some
                general averages for children in the UK:
            </p>

            <ul class="list-disc ml-5">
                <li><span class="font-semibold">Total:</span> 10-12</li>
                <li><span class="font-semibold">Peer difficulties:</span> 2-3</li>
                <li><span class="font-semibold">Hyperactivity / Inattention:</span>  3-4</li>
                <li><span class="font-semibold">Conduct difficulties:</span> 1-2</li>
                <li><span class="font-semibold">Emotional symptoms:</span> 2-3</li>
                <li><span class="font-semibold">Prosocial behaviour:</span> 7-8</li>
            </ul>

            <p>
                These averages can help provide context when interpreting an individual child’s score.
            </p>

            <h3 class="font-semibold">Interpreting the Responses</h3>

            <p>
                Each item on the SDQ provides valuable information about a child's emotional and behavioural
                functioning. Here's how the individual responses are interpreted:
            </p>

            <ul class="space-y-4">
                <li><span class="font-semibold">Emotional symptoms</span>
                    <p class="italic text-gray-500">(e.g., "I get nervous or worried")</p>
                    <p>Higher scores here (1 or 2) indicate the child may be struggling with anxiety, sadness, or
                        emotional
                        regulation issues. Low scores (0) suggest the child is emotionally stable.</p>
                </li>

                <li><span class="font-semibold">Conduct difficulties</span>
                    <p class="italic text-gray-500">(e.g., "I often lose my temper")</p>
                    <p>Higher scores indicate behavioural problems like aggression, rule-breaking, or conduct disorders.
                        Low
                        scores suggest good behaviour and self-control.</p>
                </li>

                <li><span class="font-semibold">Hyperactivity / Inattention</span>
                    <p class="italic text-gray-500">(e.g., "I am often fidgeting or
                        restless")</p>
                    <p>Higher scores suggest attention or hyperactivity issues, which might indicate ADHD or other
                        similar
                        conditions. Lower scores are typical for children who can focus and sit still.</p>
                </li>

                <li><span class="font-semibold">Peer difficulties</span>
                    <p class="italic text-gray-500">(e.g., "I have difficulty getting along with other
                        children")</p>
                    <p>High scores here can suggest social difficulties, such as trouble making friends, bullying, or
                        being
                        isolated. Low scores suggest the child has healthy peer relationships.</p>
                </li>

                <li><span class="font-semibold">Prosocial behaviour</span>
                    <p class="italic text-gray-500">(e.g., "I am helpful if someone is hurt or
                        upset")</p>
                    <p>
                        High scores indicate the child is cooperative, empathetic, and helpful in social situations. Low
                        scores
                        might suggest the child has difficulties with social relationships or empathy.</p>
                </li>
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
