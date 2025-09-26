@props(['items'])

<div>
    <h2 class="text-xl font-light mb-6">Newsfeed</h2>
    @if ($items->isEmpty())
        <div class="py-4 text-gray-500 border-t border-gray-200">
            No news is good news!
        </div>
    @else
        <div class="flow-root max-h-80 overflow-y-scroll p-4 border rounded-md border-gray-200 shadow-inner">
            <ul role="list" class="-mb-8">
                @foreach ($items as $item)
                    @if ($loop->last)
                        <x-timeline-item :item="$item" last />
                    @else
                        <x-timeline-item :item="$item" />
                    @endif
                @endforeach
            </ul>
        </div>
    @endif
</div>
