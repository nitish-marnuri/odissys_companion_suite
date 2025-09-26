<x-layout>
    @can('viewAny', Auth::User(), \App\Models\Interventions::class)
        <x-breadcrumbs class="mb-8" :breadcrumbs="['Interventions' => route('interventions.index'), $intervention->name => null]" />
    @endcan

    <x-container>
        <div class="w-full xl:w-2/3">
            <x-errors class="mb-8" />
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-start mb-4">
            @if ($intervention->logo)
                <img src="{{ '/storage/' . $intervention->logo }}" alt="{{ $intervention->name }}"
                    class="flex justify-center items-center size-52 sm:size-32 aspect-square rounded-full text-4xl mb-2 sm:mb-0 mr-0 sm:mr-8" />
            @else
                <div
                    class="flex justify-center items-center size-24 aspect-square rounded-full bg-yellow-500 text-white text-4xl mb-4 sm:mb-0 mr-0 sm:mr-8">
                    {{ $intervention->initials() }}
                </div>
            @endif
            <div class="flex sm:flex-col flex-col-reverse">
                <h1 class="text-3xl font-normal text-center sm:text-left mt-4 sm:mt-0 mb-4 sm:mb-0">
                    {{ $intervention->name }}</h1>
                @can('update', $intervention)
                    @if ($intervention->logo)
                        <div class="flex justify-center sm:justify-start space-x-2 items-center sm:mt-2 mb-4 sm:mb-0">
                            <form method="delete" action="{{ route('interventions.destroy-logo', $intervention) }}"
                                x-data="{ buttonDisabled: false }" x-on:submit="buttonDisabled = true">
                                @csrf
                                <button x-bind:disabled="buttonDisabled" class="flex justify-start items-center space-x-2">
                                    @svg('heroicon-o-trash', ['class' => 'size-5 shrink-0 text-red-500'])
                                    <span type="submit" class="text-gray-500 text-xs">Remove avatar</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('interventions.store-logo', $intervention) }}"
                            enctype="multipart/form-data" class="mb-4 sm:mb-0" x-data="{ buttonDisabled: false }"
                            x-on:submit="buttonDisabled = true">
                            @csrf
                            <input class="hidden" type="file" id="logo-upload" name="logo" />
                            <script>
                                document.getElementById('logo-upload').addEventListener('change', function() {
                                    var fileName = this.files[0] ? this.files[0].name : null;
                                    document.getElementById('logo-filename').textContent = fileName ?? '';
                                });
                            </script>
                            <div class="flex justify-center sm:justify-start space-x-4 items-center sm:mt-2">
                                <label for="logo-upload"
                                    class="w-72 text-xs text-gray-500 rounded-md cursor-pointer border-dashed border-2 py-1 px-2">
                                    <span id="logo-filename">Click here to select an avatar</span>
                                </label>
                                <x-button x-bind:disabled="buttonDisabled" size="small">
                                    @svg('heroicon-o-cloud-arrow-up', ['class' => 'size-5 shrink-0 text-white'])
                                </x-button>
                            </div>
                        </form>
                    @endif
                @endcan
            </div>
        </div>

        <div class="w-full xl:w-2/3">
            @if (session()->pull('interventions.updated'))
                <x-alert type="success">Intervention updated!</x-alert>
            @endif
            <x-errors />

            <div class="mt-8">
                <x-list class="mt-6">
                    @if ($intervention->description)
                        <x-list-item label="Description">{!! nl2br(e($intervention->description)) !!}</x-list-item>
                    @endif
                    @if ($intervention->website)
                        <x-list-item label="Website">
                            <x-link href="http://{{ $intervention->website }}" target="_blank">
                                <div class="flex space-x-2 items-center">
                                    <span>{{ $intervention->website }}</span>
                                    @svg('heroicon-o-arrow-top-right-on-square', ['class' => 'size-5 shrink-0 text-gray-500'])
                                </div>
                            </x-link>
                        </x-list-item>
                    @endif
                    @if ($intervention->labels)
                        <x-list-item label="Labels">
                            @foreach (explode(',', $intervention->labels) as $label)
                                <x-badge variant="success" class="mr-1 mb-2">{{ ucfirst(trim($label)) }}</x-badge>
                            @endforeach
                        </x-list-item>
                    @endif
                    <x-list-item label="Added on">{{ $intervention->created_at->format('jS F Y') }}</x-list-item>
                </x-list>

                @can('update', $intervention)
                    <div class="flex justify-end mt-8">
                        <x-button-link size="md" :href="route('interventions.edit', $intervention)">
                            Edit
                        </x-button-link>
                    </div>
                @endcan
            </div>
        </div>
    </x-container>
</x-layout>
