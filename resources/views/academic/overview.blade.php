<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Academic Overview</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Sessions</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $sessions->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Classes</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $classes->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Subjects</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $subjects->count() }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Active Sessions</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($sessions as $session)
                        <span class="px-3 py-1 rounded-full text-sm {{ $session->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $session->name }}
                        </span>
                    @empty
                        <span class="text-sm text-gray-500">No sessions found.</span>
                    @endforelse
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Class and Sections</h3>
                    <ul class="space-y-2 text-sm">
                        @foreach($classes as $class)
                            <li>
                                <span class="font-medium">{{ $class->name }}</span>
                                <span class="text-gray-500">- {{ $sections->where('school_class_id', $class->id)->pluck('name')->join(', ') ?: 'No sections' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Departments and Classrooms</h3>
                    <p class="text-sm text-gray-500 mb-2">Departments: {{ $departments->pluck('name')->join(', ') ?: 'None' }}</p>
                    <p class="text-sm text-gray-500">Classrooms: {{ $classRooms->pluck('name')->join(', ') ?: 'None' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
