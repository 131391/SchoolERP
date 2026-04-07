<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Teacher Academic Overview</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-5 text-indigo-800">
                This teacher view focuses on class and subject planning context.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Active Session</p>
                    <p class="text-xl font-semibold text-gray-800">{{ optional($sessions->firstWhere('is_active', true))->name ?? 'N/A' }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Total Classes</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $classes->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Total Subjects</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $subjects->count() }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Subjects by Class</h3>
                <ul class="space-y-2 text-sm">
                    @foreach($classes as $class)
                        <li>
                            <span class="font-medium">{{ $class->name }}</span>
                            <span class="text-gray-500">
                                - {{ $subjects->where('school_class_id', $class->id)->pluck('name')->unique()->join(', ') ?: 'No subjects assigned' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
