<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Exams and Marks</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <livewire:exam.exam-manager />
            <livewire:exam.grade-manager />
            <livewire:exam.mark-entry-form />
            <livewire:exam.mark-report />
        </div>
    </div>
</x-app-layout>
