@props(['name', 'label', 'data', 'value' => '', 'required' => false, 'emit', 'default' => null, 'description' => null])

<label {{ $attributes->merge(['class' => 'block']) }}>
    <span class="block text-sm/6 font-medium text-gray-900">
        {{ $label ?? ucwords($name) }}
        @if ($required)
            <span class="text-red-500 font-bold">*</span>
        @endif
    </span>

    @if ($description)
        <p class="mt-1 text-sm/6 text-gray-500">{{ $description }}</p>
    @endif
    <select
        class="block w-full rounded-md bg-white px-3 py-1.5 text-gray-900 border border-gray-300 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 text-sm/6"
        name="{{ $name }}"
        @isset($emit) x-on:change="$dispatch(@js($emit))" @endisset
        {{ $required ? 'required' : '' }}>
        @if ($default)
            <option selected disabled hidden value="">{{ $default }}</option>
        @endif
        @foreach ($data as $key => $text)
            <option value="{{ $key }}" {{ old($name, $value) === $key ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>
</label>
