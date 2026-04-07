<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Parent Library View</h2></x-slot>
    <div class="py-8"><div class="max-w-none  sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold mb-3">Recent Book Issues</h3>
            <ul class="text-sm text-gray-700 space-y-2">
                @forelse($issues as $issue)
                    <li>{{ $issue->student?->name }} - {{ $issue->book?->name }} ({{ ucfirst($issue->status) }})</li>
                @empty
                    <li class="text-gray-500">No issue records.</li>
                @endforelse
            </ul>
        </div>
    </div></div>
</x-app-layout>
