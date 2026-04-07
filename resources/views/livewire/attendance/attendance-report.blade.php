<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Monthly Attendance Report</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
            <select wire:model.live="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Select Session</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">{{ $session->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="schoolClassId" class="rounded-lg border-gray-300">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="sectionId" class="rounded-lg border-gray-300">
                <option value="">Select Section</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
            <input type="month" wire:model.live="month" class="rounded-lg border-gray-300" />
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2 pr-4">Student</th>
                    <th class="py-2 pr-4">Present</th>
                    <th class="py-2 pr-4">Absent</th>
                    <th class="py-2 pr-4">Late</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report as $row)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $row['student'] }}</td>
                        <td class="py-2 pr-4 text-emerald-700">{{ $row['present'] }}</td>
                        <td class="py-2 pr-4 text-rose-700">{{ $row['absent'] }}</td>
                        <td class="py-2 pr-4 text-amber-700">{{ $row['late'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No attendance data found for selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
