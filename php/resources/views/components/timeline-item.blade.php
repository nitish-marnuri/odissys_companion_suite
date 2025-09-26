@props(['item', 'last' => false])

@php
    $type = $item::class;

    if ($type == 'App\Models\ScwsQuestionnaire') {
        $icon = 'heroicon-o-chat-bubble-left-right';
        $colour = 'text-green-500';
        $title = 'SCWBS';
        $resource = 'scws-questionnaires';
    } elseif ($type == 'App\Models\SdqQuestionnaire') {
        $icon = 'heroicon-o-chat-bubble-left-right';
        $colour = 'text-green-500';
        $title = 'SDQ';
        $resource = 'sdq-questionnaires';
    } elseif ($type == 'App\Models\ResilienceQuestionnaire') {
        $icon = 'heroicon-o-chat-bubble-left-right';
        $colour = 'text-green-500';
        $title = 'NMRQ';
        $resource = 'resilience-questionnaires';
    } elseif ($type == 'App\Models\Report') {
        $icon = 'heroicon-o-chart-bar';
        $colour = 'text-sky-500';
        $title = 'Report';
        $resource = 'reports';
    } elseif ($type == 'App\Models\SafeguardingDisclosure') {
        $icon = 'heroicon-o-bell-alert';
        $colour = 'text-amber-500';
        $title = 'Disclosure';
        $resource = 'disclosures';
    } elseif ($type == 'App\Models\Note') {
        $icon = 'heroicon-o-pencil-square';
        $colour = 'text-indigo-500';
        $title = 'Note';
        $resource = 'notes';
    } elseif ($type == 'App\Models\Participant') {
        $icon = 'heroicon-o-user-circle';
        $colour = 'text-pink-500';
        $title = 'Participant';
        $resource = 'participants';
    } elseif ($type == 'App\Models\ParticipantFeedback') {
        $icon = 'heroicon-o-chat-bubble-left-right';
        $colour = 'text-green-500';
        $title = 'Feedback';
        $resource = 'participant-feedback';
    } else {
        $icon = 'heroicon-o-question-mark-circle';
        $colour = 'text-black';
        $title = 'Something';
        $resource = '';
    }
@endphp

<li>
    <div class="relative pb-8">
        @unless ($last)
            <span class="absolute left-4 ml-px top-4 h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
        @endunless
        <div class="relative flex space-x-3 items-center">
            <div>
                <div
                    class="{{ 'flex size-8 p-4 border-2 items-center justify-center rounded-full bg-white ring-8 ring-white ' . $colour }}">
                    @if ($title == 'Participant')
                        @svg($icon, 'size-6 shrink-0')
                    @else
                        @svg($icon, 'size-5 shrink-0')
                    @endif
                </div>
            </div>
            <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5 items-center">
                <div class="flex flex-col">
                    @if ($title == 'Participant')
                        <div class="flex flex-col sm:flex-row">
                            <p class="text-sm text-gray-500 mr-1"><span class="font-semibold text-gray-700">{{ $title }}</span> created for</p>
                            <x-link class="text-sm" :href="route('schools.show', $item->school)">{{ $item->school->name }}</x-link>
                        </div>
                        <div class="text-sm text-gray-500">
                            named <x-link :href="route('participants.show', $item)">{{ $item->name }}</x-link>
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row">
                            <p class="text-sm text-gray-500 mr-1"><span class="font-semibold text-gray-700">{{ $title }}</span> created</p>
                            <p class="text-sm text-gray-500">for <x-link :href="route('participants.show', $item->participant)">{{ $item->participant->name }}</x-link></p>
                        </div>
                        <div class="text-sm text-gray-500">
                            by <x-link :href="route('users.show', $item->createdBy)">{{ $item->createdBy->name }}</x-link>
                        </div>
                    @endif
                </div>
                <div class="text-right text-sm text-gray-500">
                    <div class="text-xs whitespace-nowrap">{{ $item->created_at->diffForHumans() }}</div>
                    <div class="font-semibold text-gray-700">{{ $item->created_at->format('H:i d/m') }}</div>
                </div>
            </div>
        </div>
    </div>
</li>
