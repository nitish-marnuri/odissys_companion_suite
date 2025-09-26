<x-layout>
    <x-breadcrumbs class="mb-4" :breadcrumbs="['Users' => null]" />

    <x-container>
        <div class="mb-8">
            @if ($link = session()->pull('invite.created'))
                <x-alert class="mb-6" type="success">
                    Invitation sent!
                </x-alert>
            @endif
        </div>

        @php
            $tabs = [
                [
                    'label' => 'Users',
                    'tab' => '#users',
                    'count' => null,
                ],
            ];

            if (Gate::allows('view-invitations')) {
                $tabs[] = [
                    'label' => 'Invitations',
                    'tab' => '#invitations',
                    'count' => $invitations->filter(fn($invite) => !$invite->hasExpired())->count(),
                ];
            }
        @endphp

        @can('view-invitations')
            <x-tabs :tabs="$tabs" class="-mt-8 sm:-mt-0">
                <x-tabbed-content tab="#users">
                    <x-collections.user :users="$users" />
                    <x-pagination-controls :collection="$users" />
                </x-tabbed-content>

                <x-tabbed-content tab="#invitations">
                    <x-heading class="mb-14" title="Invitations" />
                    <x-tables.invitations :invitations="$invitations" />
                </x-tabbed-content>
            </x-tabs>
        @else
            <x-collections.user :users="$users" />
            <x-pagination-controls :collection="$users" />
        @endcan
    </x-container>
</x-layout>
