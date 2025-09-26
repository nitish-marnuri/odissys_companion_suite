@props(['text', 'message' => 'Copied successfully!', 'noUrl' => false])

<div {{ $attributes->merge([
    'class' => 'p-2 flex text-xs font-medium items-center cursor-pointer bg-gray-100 rounded-lg text-gray-700
                    hover:bg-gray-200 transition-colors duration-75',
]) }}
    x-data="{
        copied: false,
        copy() {
            $clipboard(@js($text))
            this.copied = true
            setTimeout(() => this.copied = false, 1500)
        }
    }" @click="copy()">
    <x-heroicon-o-document-duplicate class="size-4 shrink-0 text-gray-800" />

    <span x-show="! copied" class="ml-2 whitespace-nowrap overflow-x-scroll [&::-webkit-scrollbar]:h-0">{{ $text }}</span>
    <span x-show="copied" class="ml-2 overflow-x-scroll [&::-webkit-scrollbar]:h-0">{{ $message }}</span>
</div>
