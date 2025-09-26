@props(['collection'])

@php
    $meta = json_decode($collection->toJson());

    if (! $collection instanceOf \Illuminate\Pagination\LengthAwarePaginator) {
        $meta = (object) $meta;
        $meta->total = 0;
    }
@endphp

@if ($meta->total > config('portal.pagination.per_page'))
    <div {{ $attributes->merge(['class' => 'flex-1 flex items-center justify-start mb-4']) }}>
        <p class="text-sm text-gray-700 leading-5">
            Showing
            <span class="font-medium">{{ $meta->from }}</span>
            to
            <span class="font-medium">{{ $meta->to }}</span>
            of
            <span class="font-medium">{{ $meta->total }}</span>
            results
        </p>
    </div>
@endif
