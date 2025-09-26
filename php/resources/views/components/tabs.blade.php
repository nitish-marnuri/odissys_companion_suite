@props(['tabs'])

<div x-data="{ tab: window.location.hash ? window.location.hash : '{{ $tabs[0]['tab'] }}' }">
    <div {{ $attributes->merge(['class' => 'container mx-auto mb-4 sm:mb-12']) }}>
        <div class="block">
            <div class="sm:border-b border-gray-200">
                <!-- Mobile helper message-->
                <div class="block mb-2 text-gray-400 sm:hidden min-h-4 text-xs">
                    <span x-show="mobileTabScroll.scrollWidth > mobileTabScroll.clientWidth" style="display:none;"
                        x-cloak>Swipe here
                        for more menu options</span>
                </div>
                <nav class="justify-start -mb-px flex" aria-label="Tabs">
                    <!-- Mobile tabs-->
                    <div id="mobileTabScroll"
                        class="sm:hidden overflow-x-scroll sm:overflow-x-auto justify-start -mb-px flex space-x-1"
                        aria-label="Tabs">
                        <span class="mb-4 rounded py-1 text-sm bg-indigo-600">&nbsp;</span>
                        @foreach ($tabs as $tab)
                            <a x-on:click="tab='{{ $tab['tab'] }}'" class="sm:hidden mb-4">
                                <x-pill size="lg" class="" variant="secondary"
                                    x-bind:class="tab == '{{ $tab['tab'] }}' ? 'bg-indigo-100 text-indigo-700 border-indigo-500' :
                                        'bg-gray-200 text-gray-600 border-gray-400'">
                                    {{ $tab['label'] }}
                                </x-pill>
                            </a>
                        @endforeach
                        <span x-show="mobileTabScroll.scrollWidth > mobileTabScroll.clientWidth" style="display:none;"
                            x-cloak class="mb-4 rounded py-1 text-sm bg-indigo-600">&nbsp;</span>
                    </div>
                    <!-- Desktop tabs-->
                    <div id="desktopTabScroll"
                        class="hidden sm:flex sm:overflow-x-scroll xl:overflow-x-auto justify-start -mb-px space-x-1 [&::-webkit-scrollbar]:h-0"
                        aria-label="Tabs">
                        @foreach ($tabs as $tab)
                            <a x-on:click="tab='{{ $tab['tab'] }}'"
                                class="hidden sm:flex whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium cursor-pointer"
                                :class="{
                                    'border-indigo-500 text-indigo-600': tab ==
                                        '{{ $tab['tab'] }}',
                                    'border-transparent text-gray-500 hover:border-gray-200 hover:text-gray-700': tab !=
                                        '{{ $tab['tab'] }}'
                                }">
                                <span class="px-4" x-data="{ variant: tab == '{{ $tab['tab'] }}' ? 'primary' : 'secondary' }">
                                    {{ $tab['label'] }}
                                    @isset($tab['count'])
                                        <x-pill class="ml-1 hidden sm:inline-block g-gray-200 text-gray-600"
                                            variant="secondary"
                                            x-bind:class="tab == '{{ $tab['tab'] }}' ? 'bg-indigo-100 text-indigo-700' :
                                                'bg-gray-200 text-gray-600'">
                                            {{ $tab['count'] }}
                                        </x-pill>
                                    @endisset
                                </span>
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
        </div>
    </div>
    {{ $slot }}
</div>
