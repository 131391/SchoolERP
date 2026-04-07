<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Book' : 'Create Book' }}</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input wire:model="name" type="text" placeholder="Book Name" class="rounded-lg border-gray-300" />
            <input wire:model="author" type="text" placeholder="Author" class="rounded-lg border-gray-300" />
            <input wire:model="copies" type="number" min="0" placeholder="Copies" class="rounded-lg border-gray-300" />
            <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Book</th><th class="py-2 pr-4">Author</th><th class="py-2 pr-4">Copies</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($books as $book)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $book->name }}</td>
                        <td class="py-2 pr-4">{{ $book->author }}</td>
                        <td class="py-2 pr-4">{{ $book->copies }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $book->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $book->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No books found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
