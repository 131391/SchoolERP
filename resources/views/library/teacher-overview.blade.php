<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Teacher Library View</h2></x-slot>
    <div class="py-8"><div class="max-w-none  sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold mb-3">Books</h3>
            <p class="text-sm text-gray-600">{{ $books->pluck('name')->join(', ') ?: 'No books available' }}</p>
        </div>
    </div></div>
</x-app-layout>
