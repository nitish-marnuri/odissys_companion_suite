<x-layout>
    <x-card class="max-w-lg">
        <x-errors class="mb-6"/>

        <form method="POST" action="{{ route('scws-questionnaires.import.create') }}" enctype="multipart/form-data">
            @csrf

            <input type="file" name="file" accept="text/csv" required>

            <div class="mt-6 flex">
                <x-button>Import</x-button>
                <x-button-link variant="secondary" class="ml-2" :href="route('scws-questionnaires.index')">
                    Cancel
                </x-button-link>
            </div>
        </form>
    </x-card>
</x-layout>
