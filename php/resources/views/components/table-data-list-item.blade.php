@props(['label' => ''])

<dt class="sr-only sm:hidden">{{ $label }}</dt>
<dd class="text-gray-500 leading-6 truncate max-w-96">
    {{ $slot }}
</dd>
