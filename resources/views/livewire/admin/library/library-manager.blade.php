<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Library Management</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage books and circulation</p>
        </div>
        <div class="flex gap-2">
            @if($activeTab === 'books')
                <button wire:click="openCreateBook" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Book
                </button>
            @else
                <button wire:click="openIssueModal" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Issue Book
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-hidden mb-6">
        <div class="flex border-b border-gray-200 dark:border-slate-700">
            <button wire:click="switchTab('books')" class="flex-1 py-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'books' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 bg-gray-50 dark:bg-slate-700/50' }}">
                Book Inventory
            </button>
            <button wire:click="switchTab('issues')" class="flex-1 py-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === 'issues' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 bg-gray-50 dark:bg-slate-700/50' }}">
                Circulation & Issues
            </button>
        </div>
        <div class="p-4 bg-white dark:bg-slate-800">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="{{ $activeTab === 'books' ? 'Search books by title or author...' : 'Search issues by book title...' }}" class="w-full md:max-w-md rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
        </div>
    </div>

    @if($activeTab === 'books')
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Book Title</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Author</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600 dark:text-gray-300">Total Copies</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600 dark:text-gray-300">Available</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @forelse($books as $book)
                        @php $available = $book->copies - $book->issues_count; @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition">
                            <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $book->name }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $book->author ?? '—' }}</td>
                            <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-400">{{ $book->copies }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $available > 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400' }}">
                                    {{ $available }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button wire:click="editBook({{ $book->id }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-xs font-medium">Edit</button>
                                <button wire:click="deleteBook({{ $book->id }})" wire:confirm="Delete book?" class="text-rose-600 dark:text-rose-400 hover:text-rose-800 text-xs font-medium">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No books found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if(method_exists($books, 'links'))
                <div class="p-4 border-t border-gray-100 dark:border-slate-700">{{ $books->links() }}</div>
            @endif
        </div>
    @else
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Book</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Issued To</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Issue Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Due Date</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-600 dark:text-gray-300">Status</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @forelse($issues as $issue)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition">
                            <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-200">{{ $issue->book->name }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $issue->student->name }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $issue->issued_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                @if($issue->status === 'issued' && $issue->due_date < now())
                                    <span class="text-rose-600 dark:text-rose-400 font-medium">{{ $issue->due_date->format('M d, Y') }} (Overdue)</span>
                                @else
                                    {{ $issue->due_date->format('M d, Y') }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $issue->status === 'returned' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400' }}">
                                    {{ ucfirst($issue->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($issue->status === 'issued')
                                    <button wire:click="returnBook({{ $issue->id }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-xs font-medium">Mark Returned</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No issues found.</td></tr>
                    @endforelse
                </tbody>
            @if(method_exists($issues, 'links'))
                <div class="p-4 border-t border-gray-100 dark:border-slate-700">{{ $issues->links() }}</div>
            @endif
        </div>
    @endif

    {{-- Book Modal --}}
    @if($showBookModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showBookModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">{{ $editingBookId ? 'Edit' : 'Add' }} Book</h3>
                <form wire:submit="saveBook" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Book Title *</label>
                        <input wire:model="bookName" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        @error('bookName') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Author</label>
                        <input wire:model="author" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Total Copies *</label>
                        <input wire:model="copies" type="number" min="1" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        @error('copies') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" wire:click="$set('showBookModal', false)" class="px-5 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">{{ $editingBookId ? 'Update' : 'Add' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Issue Modal --}}
    @if($showIssueModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showIssueModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">Issue Book to Student</h3>
                <form wire:submit="saveIssue" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Select Book *</label>
                        <select wire:model="selectedBookId" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            <option value="">Select...</option>
                            @foreach($allBooks as $book)
                                <option value="{{ $book->id }}">{{ $book->name }} ({{ $book->author }})</option>
                            @endforeach
                        </select>
                        @error('selectedBookId') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Select Student *</label>
                        <select wire:model="selectedStudentId" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            <option value="">Select...</option>
                            @foreach($allStudents as $student)
                                <option value="{{ $student->user->id }}">{{ $student->user->name }} ({{ $student->code }})</option>
                            @endforeach
                        </select>
                        @error('selectedStudentId') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Issue Date *</label>
                            <input wire:model="issueDate" type="date" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('issueDate') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Due Date *</label>
                            <input wire:model="dueDate" type="date" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('dueDate') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" wire:click="$set('showIssueModal', false)" class="px-5 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">Issue</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
