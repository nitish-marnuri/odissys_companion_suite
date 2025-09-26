@props(['records', 'resource', 'withParticipant' => false])

<ul>
    @foreach ($records as $record)
        <li
            class="flex justify-between items-center p-4 last:border-none border-b border-gray-200 text-sm/6 hover:bg-gray-100">
            <div class="flex flex-col">
                <span class="font-medium text-gray-900">{{ $record->name ?? $record->participant->name }}</span>
                <span
                    class="font-light text-gray-600 text-xs">{{ $record->created_at->format('jS F Y') }}</span>
            </div>
            @php
                $args = [];

                if ($withParticipant) {
                    $args[] = $record->participant;
                }

                $args[] = $record;
            @endphp
            <x-link href="{{ route($resource.'.show', $args) }}">View</x-link>
        </li>
    @endforeach
</ul>
