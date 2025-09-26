<x-layout>
    <x-card class="max-w-4xl"
            :heading="'SCWS Import ' . $import->id">
        @if(session()->pull('questionnaires.scws.imported'))
            <x-alert class="mb-6" type="success">Questionnaires imported successfully!</x-alert>
        @endif

        <table class="min-w-full">
            <thead>
                <tr>
                    <th>Message</th>
                    <th>School</th>
                    <th>Name</th>
                    <th>Reason</th>
                </tr>
            </thead>

            <tbody>
                @foreach($import->getResults() as $result)
                    <tr>
                        <td>{{ $result['msg'] }}</td>
                        <td>{{ $result['school'] }}</td>
                        <td>{{ $result['name'] }}</td>
                        <td>{{ $result['reason'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-card>
</x-layout>
