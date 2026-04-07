<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Student Academic Overview</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-none  sm:px-6 lg:px-8 space-y-6">
            <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-5 text-emerald-800">
                This student view highlights available academic structure and subjects.
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Academic Sessions</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $sessions->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-500">Subjects Offered</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $subjects->count() }}</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Class and Section Structure</h3>
                <ul class="space-y-2 text-sm">
                    @foreach($classes as $class)
                        <li>
                            <span class="font-medium">{{ $class->name }}</span>
                            <span class="text-gray-500">
                                - Sections: {{ $sections->where('school_class_id', $class->id)->pluck('name')->join(', ') ?: 'None' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
