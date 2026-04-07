<div class="space-y-6">
    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">{{ session('status') }}</div>
    @endif
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Issue Book</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model="bookId" class="rounded-lg border-gray-300">
                <option value="">Book</option>
                @foreach($books as $book)<option value="{{ $book->id }}">{{ $book->name }}</option>@endforeach
            </select>
            <select wire:model="studentId" class="rounded-lg border-gray-300">
                <option value="">Student</option>
                @foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }}</option>@endforeach
            </select>
            <input wire:model="issuedAt" type="date" class="rounded-lg border-gray-300" />
            <input wire:model="dueDate" type="date" class="rounded-lg border-gray-300" />
            <button wire:click="issue" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Issue</button>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Book</th><th class="py-2 pr-4">Student</th><th class="py-2 pr-4">Status</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($issues as $issue)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $issue->book?->name }}</td>
                        <td class="py-2 pr-4">{{ $issue->student?->name }}</td>
                        <td class="py-2 pr-4">{{ ucfirst($issue->status) }}</td>
                        <td class="py-2 pr-4">
                            @if($issue->status === 'issued')
                                <button wire:click="returnBook({{ $issue->id }})" class="text-emerald-600 mr-3">Return</button>
                            @endif
                            <button wire:click="delete({{ $issue->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No issues found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
