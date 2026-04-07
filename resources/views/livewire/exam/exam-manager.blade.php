<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Exam' : 'Create Exam' }}</h3>
        <form wire:submit="save" class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
            <select wire:model="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Select Session</option>
                @foreach($sessions as $session)
                    <option value="{{ $session->id }}">{{ $session->name }}</option>
                @endforeach
            </select>
            <input wire:model="name" type="text" placeholder="Mid Term" class="rounded-lg border-gray-300" />
            <input wire:model="startDate" type="date" class="rounded-lg border-gray-300" />
            <input wire:model="endDate" type="date" class="rounded-lg border-gray-300" />
            @error('name') <p class="text-sm text-rose-600 md:col-span-4">{{ $message }}</p> @enderror
            <div class="md:col-span-4 flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
                @if($editingId)
                    <button type="button" wire:click="resetForm" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="mb-4">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search exams..." class="rounded-lg border-gray-300 w-full md:w-80" />
        </div>
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Exam</th><th class="py-2 pr-4">Session</th><th class="py-2 pr-4">Dates</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($exams as $exam)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $exam->name }}</td>
                        <td class="py-2 pr-4">{{ $exam->academicSession?->name }}</td>
                        <td class="py-2 pr-4">{{ optional($exam->start_date)->format('Y-m-d') }} - {{ optional($exam->end_date)->format('Y-m-d') }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $exam->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $exam->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No exams found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
