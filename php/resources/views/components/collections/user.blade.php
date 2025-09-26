@props(['users', 'school' => null])

@if ($users->isNotEmpty())
    <x-tab-views title="Users" :create-action="route('users.create', $school ? ['school' => $school] : null)" create-label="Invite user" :createModel="\App\Models\User::class">
        <x-pagination-tracker :collection="$users" class="-mt-11" />
        <x-tabbed-content tab="#grid">
            <x-grid class="mt-4">
                @foreach ($users as $user)
                    <x-cards.user :user="$user" />
                @endforeach
            </x-grid>
        </x-tabbed-content>

        <x-tabbed-content tab="#list">
            <div class="-mx-4 sm:-mx-0 px-4">
                <x-tables.user :users="$users" />
            </div>
        </x-tabbed-content>
    </x-tab-views>
@else
    <x-heading title="Users" />
    <x-empty class="mt-6">
        <div class="flex flex-col justify-center items-center text-sm text-gray-500 text-center">
            @svg('heroicon-o-computer-desktop', 'size-24 shrink-0 text-indigo-500 mb-4')
            <p class="text-lg mb-2 font-semibold text-gray-700">No users found</p>
            <p>Collegues from your associated schools can be accessed from here.</p>
        </div>
    </x-empty>
@endif
