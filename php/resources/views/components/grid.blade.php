<ul role="list"
    {{ $attributes->merge(['class' => 'grid grid-cols-1 gap-x-4 gap-y-4 sm:gap-y-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4']) }}>
    {{ $slot }}
</ul>
