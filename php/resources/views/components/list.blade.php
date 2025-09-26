<div {{ $attributes->merge(['class' => 'border-t-2 border-indigo-600']) }}>
    <dl class="divide-y divide-gray-200">
        {{ $slot }}
    </dl>
</div>
