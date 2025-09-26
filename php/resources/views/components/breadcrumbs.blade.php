@props(['breadcrumbs' => []])

<div class="bg-gray-100">
    <div {{ $attributes->merge(['class' => 'flex items-baseline py-4 container px-4 mx-auto']) }}>
        @foreach ($breadcrumbs as $breadcrumb => $href)
            @if ($href)
                <x-link variant="small" :href="$href" class="truncate">
                    {{ $breadcrumb }}
                </x-link>
            @else
                <span class="text-sm">
                    {{ $breadcrumb }}
                </span>
            @endif

            @if (!$loop->last)
                <span class="mx-2 text-gray-400 text-sm">/</span>
            @endif
        @endforeach
    </div>
</div>
