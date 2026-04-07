<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Parent Academic Overview</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <div class="bg-amber-50 border border-amber-100 rounded-lg p-5 text-amber-800">
                This parent view summarizes the school academic setup used to track children.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Classes</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $classes->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Departments</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $departments->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Classrooms</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $classRooms->count() }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Session Timeline</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($sessions as $session)
                        <span class="px-3 py-1 rounded-full text-sm {{ $session->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $session->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
