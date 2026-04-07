<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Parent Communication</h2></x-slot>
    <div class="py-8"><div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold mb-3">Notices and Events</h3>
            <ul class="text-sm text-gray-700 space-y-2">
                @foreach($notices as $notice)<li>Notice: {{ $notice->title }}</li>@endforeach
                @foreach($events as $event)<li>Event: {{ $event->title }}</li>@endforeach
            </ul>
        </div>
    </div></div>
</x-app-layout>
