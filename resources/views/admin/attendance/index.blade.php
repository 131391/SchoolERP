<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Attendance Management</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <livewire:attendance.attendance-grid />
            <livewire:attendance.attendance-report />
        </div>
    </div>
</x-app-layout>
