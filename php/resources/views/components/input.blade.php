@props(['name', 'label', 'type' => 'text', 'inputMode' => false, 'value' => '', 'required' => false, 'readonly' => false, 'noAutoComplete' => false, 'noIcon' => false])

<label {{ $attributes->merge(['class' => 'block']) }}>
    <span class="flex items-center text-sm/6 font-medium text-gray-900">
        {{ $label ?? ucwords($name) }}
        @if ($required)
            <span class="ml-1 text-red-500 font-bold">*</span>
        @endif
        @if ($readonly && ! $noIcon)
            @svg('heroicon-o-lock-closed', 'ml-1 text-gray-500 size-4 shrink-0')
        @endif
    </span>

    <input class="block w-full rounded-md px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6 {{ $readonly ? 'bg-gray-100 cursor-not-allowed' : 'bg-white' }}" name="{{ $name }}"
        type="{{ $type }}" value="{{ $type !== 'password' ? old($name, $value) : '' }}" {{ $inputMode ? 'inputmode=' . $inputMode : '' }}
        {{ $readonly ? 'readonly' : '' }} {{ $noAutoComplete ? 'autocomplete=new-password' : '' }}>
</label>
