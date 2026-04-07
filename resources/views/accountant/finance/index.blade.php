<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Accountant Finance Panel</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800">Exports</h3>
                <div class="mt-3 flex gap-3">
                    <a href="{{ route('finance.export.invoices.csv') }}" class="px-4 py-2 bg-gray-900 text-white rounded-lg">Export CSV</a>
                    <a href="{{ route('finance.export.invoices.pdf') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg">Export PDF</a>
                </div>
            </div>
            <livewire:finance.invoice-manager />
            <livewire:finance.expense-category-manager />
            <livewire:finance.expense-manager />
        </div>
    </div>
</x-app-layout>
