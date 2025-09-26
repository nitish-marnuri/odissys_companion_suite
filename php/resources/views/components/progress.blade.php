@props(['steps' => []])

<div {{ $attributes->merge(['class' => '']) }} x-data="{ step: 0 }">
    <!-- Desktop progress tracker -->
    <nav aria-label="Progress" class="hidden md:block mb-16">
        <ol role="list" class="space-y-4 md:flex md:space-x-8 md:space-y-0">
            @for ($i = 0; $i < count($steps); $i++)
                <li class="md:flex-1">
                    <!-- Completed Step -->
                    <a x-show="step > {{ $i }}" href="#" x-on:click.prevent="step={{ $i }}" style="display:none;"
                        class="group flex flex-col border-l-4 border-indigo-600 py-2 pl-4 hover:border-indigo-800 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                        <span class="text-sm font-medium text-indigo-600 group-hover:text-indigo-800">Step
                            {{ $i + 1 }}</span>
                        <span class="font-medium">{{ $steps[$i] }}</span>
                    </a>
                    <!-- Current Step -->
                    <a x-show="step == {{ $i }}" href="#" x-on:click.prevent="step={{ $i }}" style="display:none;"
                        class="flex flex-col border-l-4 border-indigo-600 py-2 pl-4 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                        <span class="text-sm font-semibold text-indigo-600">Step {{ $i + 1 }}</span>
                        <span class="font-semibold">{{ $steps[$i] }}</span>
                    </a>
                    <!-- Upcoming Step -->
                    <a x-show="step < {{ $i }}" href="#" x-on:click.prevent="step={{ $i }}" style="display:none;"
                        class="group flex flex-col border-l-4 border-gray-200 py-2 pl-4 hover:border-gray-300 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4">
                        <span class="text-sm font-medium text-gray-500 group-hover:text-gray-700">Step
                            {{ $i + 1 }}</span>
                        <span class="text-sm font-medium">{{ $steps[$i] }}</span>
                    </a>
                </li>
            @endfor
        </ol>
    </nav>
    <!-- Mobile progress tracker -->
    <nav aria-label="Progress" class="block md:hidden">
        <ol role="list" class="flex items-center justify-center mb-12">
            @for ($i = 0; $i < count($steps); $i++)
                <!-- Completed Step -->
                <li x-show="step > {{ $i }}" class="relative pr-8 sm:pr-20" style="display:none;">
                    <div class="absolute inset-0 flex justify-center items-center" aria-hidden="true">
                        <div class="h-0.5 w-full bg-indigo-600"></div>
                    </div>
                    <a href="#" x-on:click.prevent="step={{ $i }}"
                        class="relative flex size-8 items-center justify-center rounded-full bg-indigo-600 hover:bg-indigo-900">
                        @svg('heroicon-o-check', 'z-40 size-5 shrink-0 text-white')
                    </a>
                </li>
                <!-- Current Step -->
                <li x-show="step == {{ $i }}" :class="{ 'relative pr-0': {{ $i + 1}} == {{ count($steps) }}, 'relative pr-8 sm:pr-20': {{ $i + 1}} != {{ count($steps) }}}" style="display:none;">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div x-show="{{ $i + 1}} != {{ count($steps) }}" class="h-0.5 w-full bg-gray-200"></div>
                    </div>
                    <a href="#" x-on:click.prevent="step={{ $i }}"
                        class="relative flex size-8 items-center justify-center rounded-full border-2 border-indigo-600 bg-white"
                        aria-current="step">
                        <span class="size-2.5 rounded-full bg-indigo-600" aria-hidden="true"></span>
                    </a>
                </li>
                <!-- Upcoming Step -->
                <li x-show="step < {{ $i }}" class="relative pr-8 sm:pr-20 last:pr-0" style="display:none;">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div x-show="{{ $i + 1}} != {{ count($steps) }}" class="h-0.5 w-full bg-gray-200"></div>
                    </div>
                    <a href="#" x-on:click.prevent="step={{ $i }}"
                        class="group relative flex size-8 items-center justify-center rounded-full border-2 border-gray-300 bg-white hover:border-gray-400">
                        <span class="size-2.5 rounded-full bg-transparent group-hover:bg-gray-300"
                            aria-hidden="true"></span>
                    </a>
                </li>
            @endfor
        </ol>
    </nav>
    {{ $slot }}
</div>
