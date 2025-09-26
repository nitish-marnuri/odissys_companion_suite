@props(['collection', 'tab' => false])

@if ($collection instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
    <div class="mt-4">
        @if ($tab)
            {{ $collection->appends(\Request::except('page'))->onEachSide(0)->links()->withFragment($tab) }}
        @else
            {{ $collection->appends(\Request::except('page'))->onEachSide(0)->links() }}
        @endif
    </div>
@endif
