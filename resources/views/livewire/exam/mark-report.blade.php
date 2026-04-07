<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Mark Report</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model.live="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Session</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">{{ $session->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="examId" class="rounded-lg border-gray-300">
                <option value="">Exam</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="schoolClassId" class="rounded-lg border-gray-300">
                <option value="">Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="sectionId" class="rounded-lg border-gray-300">
                <option value="">Section</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="subjectId" class="rounded-lg border-gray-300">
                <option value="">Subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Student</th><th class="py-2 pr-4">Exam</th><th class="py-2 pr-4">Subject</th><th class="py-2 pr-4">Mark</th></tr></thead>
            <tbody>
                @forelse($marks as $mark)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $mark->student?->name }}</td>
                        <td class="py-2 pr-4">{{ $mark->exam?->name }}</td>
                        <td class="py-2 pr-4">{{ $mark->subject?->name }}</td>
                        <td class="py-2 pr-4">{{ $mark->mark_obtained }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No marks available for selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
