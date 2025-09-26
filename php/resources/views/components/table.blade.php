<div class="overflow-x-scroll md:overflow-auto">
    <table class="min-w-full divide-y-2 divide-indigo-600">
        <thead>
            <tr>
                {{ $heading }}
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            {{ $slot }}
        </tbody>
    </table>
</div>
