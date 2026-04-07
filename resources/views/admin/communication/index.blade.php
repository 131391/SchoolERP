<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Communication</h2></x-slot>
    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <livewire:communication.notice-manager />
            <livewire:communication.calendar-event-manager />
        </div>
    </div>
</x-app-layout>
