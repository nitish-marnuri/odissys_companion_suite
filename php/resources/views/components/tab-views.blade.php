@props(['title' => '', 'createAction' => null, 'createLabel' => 'Create new', 'createModel' => null])

<div x-data="{ tab: $persist('#grid').as('list-view') }">
    <div class="mb-4">
        <div class="flex justify-between items-center">
            <x-heading title="{{ $title }}" />
            <div class="flex w-full md:w-auto justify-end items-center">
                @if ($createAction)
                    @can('create', $createModel)
                        <div>
                            <x-button-link size="default" variant="primary" href="{{ $createAction }}"
                                class="text-white bg-indigo-600 hover:bg-indigo-500 focus-visible:outline-indigo-600">
                                {{ $createLabel }}
                            </x-button-link>
                        </div>
                    @endcan
                @endif
            </div>
        </div>
        <div class="flex justify-end items-center mt-6">
            <span class="isolate inline-flex rounded-md shadow-sm">
                <button title="Grid" href="#" x-on:click.prevent="tab='#grid'" x-on:click="tab='#grid'"
                    type="button"
                    class="relative inline-flex items-center rounded-l-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 focus:z-10"
                    :class="{
                        'shadow-inner bg-gray-100': tab ==
                            '#grid',
                        'shadow-none bg-white hover:bg-gray-50': tab !=
                            '#grid'
                    }">
                    @svg('heroicon-o-squares-2x2', 'size-6 shrink-0')
                </button>
                <button title="List" href="#" x-on:click.prevent="tab='#list'" x-on:click="tab='#list'"
                    type="button" method="POST"
                    class="relative -ml-px inline-flex items-center rounded-r-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-10"
                    :class="{
                        'shadow-inner bg-gray-100': tab ==
                            '#list',
                        'shadow-none bg-white hover:bg-gray-50': tab !=
                            '#list'
                    }">
                    @svg('heroicon-o-list-bullet', 'size-6 shrink-0')
                </button>
            </span>
        </div>
    </div>
    {{ $slot }}
</div>
