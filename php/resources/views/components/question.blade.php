@props([
    'questionNumber' => null,
    'question' => null,
    'altQuestion' => null,
    'options' => null,
    'value' => null,
    'required' => false,
    'hideQuestionNumber' => false,
])

@php
    if (is_array($question)) {
        $options = $question['options'];
        $question = $question['question'];
    }
@endphp

<fieldset {{ $attributes->merge([]) }}>
    <legend class="text-sm/6 font-semibold text-gray-900">
        <span class="flex">
            @unless ($hideQuestionNumber)
                <div class="mr-4">
                    <p class="font-semibold">Q{{ $questionNumber }}:</p>
                </div>
            @endunless
            <div>
                <p class="mb-2 font-normal">
                    {{ $question }}
                    @if ($required)
                        <span class="text-red-500 font-bold">*</span>
                    @endif
                </p>
                @if ($altQuestion)
                    <p class="mt-1 text-sm/6 text-gray-600 font-normal">
                        {{ $altQuestion }}
                    </p>
                @endif
            </div>
        </span>
    </legend>

    <div class="mt-6 ml-10 space-y-4">
        @foreach ($options as $answer => $description)
            <div class="flex items-center">
                <input id="question_{{ $questionNumber }}_answer_{{ $answer }}" name="answer_{{ $questionNumber }}"
                    type="radio" value="{{ $answer }}"
                    {{ old("answer_{$questionNumber}", $value) == $answer ? 'checked' : '' }}
                    class="relative size-4 appearance-none rounded-full border border-gray-300 bg-white before:absolute before:inset-1 before:rounded-full before:bg-white checked:border-indigo-600 checked:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:before:bg-gray-400 forced-colors:appearance-auto forced-colors:before:hidden [&:not(:checked)]:before:hidden">
                <label for="question_{{ $questionNumber }}_answer_{{ $answer }}"
                    class="ml-3 block text-sm/6 font-medium text-gray-900">{{ $description }}</label>
            </div>
        @endforeach
    </div>
</fieldset>
