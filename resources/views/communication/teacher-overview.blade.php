<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Teacher Communication</h2></x-slot>
    <div class="py-8"><div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold mb-3">Notices</h3>
            <ul class="text-sm text-gray-700 space-y-2">@foreach($notices as $notice)<li>{{ optional($notice->date)->format('Y-m-d') }} - {{ $notice->title }}</li>@endforeach</ul>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-semibold mb-3">Events</h3>
            <ul class="text-sm text-gray-700 space-y-2">@foreach($events as $event)<li>{{ $event->title }} ({{ optional($event->start_date)->format('Y-m-d H:i') }})</li>@endforeach</ul>
        </div>
    </div></div>
</x-app-layout>
