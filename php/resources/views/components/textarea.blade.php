@props(['name', 'label', 'value' => '', 'rows' => 4, 'required' => false, 'readonly' => false])

<label {{ $attributes->merge(['class' => 'block']) }}>
    <span class="block text-sm/6 font-medium text-gray-900 mb-1">
        {{ $label ?? ucwords($name) }}
        @if ($required)
            <span class="text-red-500 font-bold">*</span>
        @endif
    </span>

    <textarea
        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 [&::-webkit-scrollbar]:w-2
            [&::-webkit-scrollbar-track]:bg-gray-100
            [&::-webkit-scrollbar-thumb]:bg-gray-300
            [&::-webkit-scrollbar-thumb]:rounded-full {{ $readonly ? 'bg-gray-200' : '' }}"
        name="{{ $name }}" rows="{{ $rows }}"
        {{ $readonly ? 'readonly' : '' }}>{{ old($name, $value) }}</textarea>
</label>
