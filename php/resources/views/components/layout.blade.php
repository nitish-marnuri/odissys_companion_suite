<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white overflow-y-scroll
    [&::-webkit-scrollbar]:w-3
    [&::-webkit-scrollbar-track]:bg-gray-100
    [&::-webkit-scrollbar-thumb]:bg-gray-300
    [&::-webkit-scrollbar-thumb]:rounded-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3730a3">

    <title>{{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('img/favicon.svg') }}">
    <link rel="mask-icon" href="{{ asset('img/mask-icon.svg') }}" color="#ffffff">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    @livewireStyles

    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body x-data="{ menuOpen: false }" class="font-sans antialiased bg-white h-full">
    @auth
        @php
            $items = collect([
                [
                    'icon' => 'home',
                    'iconColour' => 'text-white',
                    'route' => 'dashboard',
                    'label' => 'Dashboard',
                    'shortLabel' => 'HME',
                    'href' => '/',
                    'show' => true,
                ],
                [
                    'icon' => 'light-bulb',
                    'iconColour' => 'text-yellow-400',
                    'route' => 'interventions',
                    'label' => 'Interventions',
                    'shortLabel' => 'INT',
                    'href' => route('interventions.index'),
                    'show' => true,
                ],
                [
                    'icon' => 'academic-cap',
                    'iconColour' => 'text-indigo-500',
                    'route' => 'schools',
                    'label' => 'Schools',
                    'shortLabel' => 'SCL',
                    'href' => route('schools.index'),
                    'show' => Gate::allows('viewAny',  Auth::user(), \App\Models\School::class),
                ],
                [
                    'icon' => 'user-circle',
                    'iconColour' => 'text-pink-500',
                    'route' => 'participants',
                    'label' => 'Participants',
                    'shortLabel' => 'PAR',
                    'href' => route('participants.index'),
                    'show' => Gate::allows('view', Auth::user(), \App\Models\Participant::class),
                ],
                [
                    'icon' => 'user-group',
                    'iconColour' => 'text-teal-400',
                    'route' => 'users',
                    'label' => 'Users',
                    'shortLabel' => 'USR',
                    'href' => route('users.index'),
                    'show' => Gate::allows('view', Auth::user(), \App\Models\User::class),
                ],
                [
                    'icon' => 'bell-alert',
                    'iconColour' => 'text-amber-500',
                    'route' => 'disclosures',
                    'label' => 'Disclosures',
                    'shortLabel' => 'DSC',
                    'href' => route('disclosures.index'),
                    'show' => Gate::allows('view', Auth::user(), \App\Models\ParticipantSafeguardingDisclosure::class),
                ],
                [
                    'icon' => 'chat-bubble-left-right',
                    'iconColour' => 'text-green-500',
                    'route' => 'questionnaires',
                    'label' => 'Questionnaires',
                    'shortLabel' => 'QST',
                    'href' => route('questionnaires.index'),
                    'show' => Auth::user()->is_admin,
                ],
                [
                    'icon' => 'chart-bar',
                    'iconColour' => 'text-sky-500',
                    'route' => 'reports',
                    'label' => 'Reports',
                    'shortLabel' => 'RPT',
                    'href' => route('reports.index'),
                    'show' => Gate::allows('view', Auth::user(), \App\Models\ParticipantReport::class),
                ],
            ])->where('show', true);
        @endphp
        <div>
            <!-- Off-canvas menu for mobile, show/hide based on off-canvas menu state. -->
            <div x-show="menuOpen" style="display:none;" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="relative z-50 md:hidden" role="dialog" aria-modal="true">

                <div class="fixed inset-0 bg-gray-900/80" aria-hidden="true"></div>

                <div class="fixed inset-0 flex" x-transition:enter="transition ease-in-out duration-300 transform"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-300 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">

                    <div class="relative mr-16 flex w-full max-w-xs flex-1" x-show="menuOpen"
                        x-transition:enter="transition ease-in-out duration-300" x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in-out duration-300"
                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                        <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                            <button @click="menuOpen = ! menuOpen" class="-m-2.5 p-2.5">
                                <span class="sr-only">Close sidebar</span>
                                <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Sidebar component, swap this element with another sidebar if you like -->
                        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-gray-900 px-6 pb-4 ring-1 ring-white/10">
                            <div class="flex h-16 shrink-0 items-center">
                                <a href="/">
                                    <img class="h-10 w-auto" src="/img/odissys-logo.svg" alt="Odissys">
                                </a>
                            </div>
                            <nav class="flex flex-1 flex-col">
                                <ul role="list" class="flex flex-1 flex-col">
                                    <li>
                                        <ul role="list" class="-mx-2 space-y-1">
                                            @foreach ($items as $item)
                                                @php $active = str_contains(explode('.', Route::currentRouteName())[0], $item['route']); @endphp
                                                <li>
                                                    <a href="{{ $item['href'] }}"
                                                        class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold {{ $active ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                                                        @svg('heroicon-o-' . $item['icon'], 'size-6 shrink-0 '.($active ? $item['iconColour'] : ''))
                                                        {{ $item['label'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li class="border-t border-gray-600 mt-2 pt-2">
                                        <a href="{{ route('users.show', Auth::user()) }}"
                                            class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-gray-400 hover:bg-gray-800 hover:text-white">
                                            @svg('heroicon-o-user', 'size-6 shrink-0')
                                            My Profile
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="w-full group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-red-600 hover:bg-gray-800 hover:text-red-600">
                                                @svg('heroicon-o-arrow-right-on-rectangle', 'size-6 shrink-0')
                                                Log Out
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Static sidebar for desktop -->
            <div class="hidden md:fixed md:inset-y-0 md:z-50 md:flex md:w-20 xl:w-72 md:flex-col">
                <!-- Sidebar component, swap this element with another sidebar if you like -->
                <div class="flex grow flex-col gap-y-1 overflow-y-auto bg-gray-900 px-6 pb-4">
                    <div class="flex h-16 shrink-0 items-center">
                        <a href="/">
                            <img class="hidden xl:block h-10 w-auto" src="/img/odissys-logo.svg" alt="Odissys">
                            <img class="xl:hidden h-10 w-auto" src="/img/favicon.svg" alt="Odissys">
                        </a>
                    </div>
                    <nav class="flex flex-1 flex-col">
                        <ul role="list" class="flex flex-1 flex-col">
                            <li>
                                <ul role="list" class="-mx-2 space-y-1">
                                    @foreach ($items as $item)
                                        @php
                                            $active = str_contains(explode('.', Route::currentRouteName())[0], $item['route']);
                                        @endphp
                                        <li>
                                            <a href="{{ $item['href'] }}"
                                                class="group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold transition-all {{ $active ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                                                @svg('heroicon-o-' . $item['icon'], 'size-6 shrink-0 mx-auto xl:mx-0 '.($active ? $item['iconColour'] : ''))
                                                <span class="hidden xl:block">{{ $item['label'] }}</span>
                                            </a>
                                            <div class="xl:hidden text-center text-gray-400 text-xs">{{ $item['shortLabel'] }}</div>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                            <li class="xl:mt-auto mt-4 border-t border-gray-600 pt-2">
                                <a href="{{ route('users.show', Auth::user()) }}"
                                    class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                                    @svg('heroicon-o-user', 'size-6 shrink-0 mx-auto xl:mx-0')
                                    <span class="hidden xl:block">My Profile</span>
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="mx-auto xl:mx-0">
                                    @csrf
                                    <button type="submit"
                                        class="w-full group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-red-700 hover:bg-gray-800 hover:text-red-600 transition-all">
                                        @svg('heroicon-o-arrow-right-on-rectangle', 'size-6 shrink-0 ml-1 xl:ml-0')
                                        <span class="hidden xl:block">Log Out</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="md:pl-20 xl:pl-72">
                <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 bg-white">
                    <button @click="menuOpen = ! menuOpen" type="button" class="p-2.5 pl-5 text-gray-700 md:hidden">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="size-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            aria-hidden="true" data-slot="icon">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="flex flex-1 gap-x-4 self-stretch">
                        <livewire:search />
                    </div>
                </div>

                <main class="pb-24">
                    <div>
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    @endauth

    @livewireScripts
</body>

</html>
