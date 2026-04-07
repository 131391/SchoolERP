<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Classrooms
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8">
            <livewire:admin.academic.class-room-manager />
        </div>
    </div>
</x-app-layout>
