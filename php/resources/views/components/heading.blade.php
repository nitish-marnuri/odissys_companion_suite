@props(['title'])

<h2 {{ $attributes->merge(['class' => 'text-xl font-light'])}}>{!! $title !!}</h2>
