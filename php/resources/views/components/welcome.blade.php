@props(['user'])

{{-- <div class="flex flex-wrap items-center justify-start sm:justify-between mb-8">
    <div class="flex items-center">
        <x-avatars.user :user="$user" class="mr-2"/>
        <h2 class="text-base text-gray-900 text-left pl-2">
            Welcome to ODISSYS,
            <span class="font-semibold mr-1">{{ $user->forename }}</span>
        </h2>
    </div>
    <img class="hidden sm:inline size-14 w-auto mb-4 sm:mb-0" src="/img/odissys-logo-black.svg" alt="Odissys">
</div> --}}

<div class="bg-gray-100">
    <div class="flex items-baseline py-4 container px-4 mx-auto">
        <div class="text-sm flex justify-between items-center">
            <h2 class="text-gray-900">
                Welcome to ODISSYS,
                <span class="font-semibold mr-1">{{ $user->forename }}</span>
            </h2>
        </div>
    </div>
</div>
