<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Academic Sessions
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8">
            <livewire:admin.academic.academic-session-manager />
        </div>
    </div>
</x-app-layout>
