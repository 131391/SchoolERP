<div class="space-y-6">
    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Mark Entry</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model.live="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Session</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">{{ $session->name }}</option>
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
            <select wire:model.live="examId" class="rounded-lg border-gray-300">
                <option value="">Exam</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Student</th><th class="py-2 pr-4">Mark</th><th class="py-2 pr-4">Grade</th></tr></thead>
            <tbody>
                @forelse($enrolments as $enrolment)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $enrolment->student?->name }}</td>
                        <td class="py-2 pr-4">
                            <input type="number" min="0" max="100" step="0.01" wire:model.live="markInputs.{{ $enrolment->student_id }}" class="rounded-lg border-gray-300 w-28" />
                        </td>
                        <td class="py-2 pr-4">{{ $gradePreview[$enrolment->student_id] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-gray-500">Select all filters to load students.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            <button wire:click="saveMarks" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Save Marks</button>
        </div>
    </div>
</div>
