@props(['invitations'])

<div>
    <x-table>
        <x-slot name="heading">
            <x-table-heading label="Name" hideOnMobile />
            <x-table-heading label="Role" hideOnMobile />
            <x-table-heading label="Status" hideOnMobile />
            {{-- <x-table-heading label="Email" hideOnMobile /> --}}
            <x-table-heading label="Link" hideOnMobile />
        </x-slot>
        @forelse ($invitations as $invite)
            @php $expiry = $invite->expires_at->diffForHumans(['syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]); @endphp
            <x-table-row>
                <x-table-cell>
                    <span class="text-gray-900 font-medium text-lg/6 sm:text-sm">{{ $invite->forename . ' ' . $invite->surname }}</span>
                    <x-table-data-list mobileOnly>
                        {{-- <x-table-data-list-item label="Email">
                            {{ $invite->email }}
                        </x-table-data-list-item> --}}
                        <x-table-data-list-item label="Role">
                            <x-badge class="mr-2 mb-2">{{ $invite->type->label() }}</x-badge>
                            @if ($invite->hasExpired())
                                <x-badge variant="error">
                                    Expired {{ $expiry }} ago
                                </x-badge>
                            @else
                                <x-badge variant="success">
                                    Expires in
                                    {{ $expiry }}
                                </x-badge>
                            @endif
                        </x-table-data-list-item>
                        <x-table-data-list-item label="Link">
                            <x-copier :text="$invite->link()" noUrl />
                        </x-table-data-list-item>
                    </x-table-data-list>
                </x-table-cell>
                <x-table-cell hideOnMobile>
                    <x-badge>{{ $invite->type->label() }}</x-badge>
                </x-table-cell>
                <x-table-cell hideOnMobile>
                    @if ($invite->hasExpired())
                        <x-badge variant="error">
                            Expired {{ $expiry }} ago
                        </x-badge>
                    @else
                        <x-badge variant="success">
                            Expires in
                            {{ $expiry }}
                        </x-badge>
                    @endif
                </x-table-cell>
                {{-- <x-table-cell hideOnMobile>
                    {{ $invite->email }}
                </x-table-cell> --}}
                <x-table-cell hideOnMobile class="max-w-32">
                    <x-copier :text="$invite->link()" />
                </x-table-cell>
            </x-table-row>
        @empty
            <x-table-row>
                <x-table-cell colspan="5">
                    No invitations found
                </x-table-cell>
            </x-table-row>
        @endforelse
    </x-table>
    <x-pagination-controls :collection="$invitations" />
</div>
