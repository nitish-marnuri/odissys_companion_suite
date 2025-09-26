@props(['text'])

<div {{ $attributes->merge(['class' => 'shadow-sm rounded-md border-2 bg-gray-50 border-gray-200 whitespace-pre-wrap p-4 text-sm/6 text-gray-700"']) }}>{!! html_entity_decode($text) !!}</div>