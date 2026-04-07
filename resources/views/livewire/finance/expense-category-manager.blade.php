<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit' : 'Create' }} Expense Category</h3>
        <div class="mt-4 flex gap-3">
            <input wire:model="name" type="text" placeholder="Utilities" class="rounded-lg border-gray-300 w-full" />
            <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
        </div>
        @error('name') <p class="text-sm text-rose-600 mt-2">{{ $message }}</p> @enderror
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Category</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $category->name }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $category->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $category->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="py-4 text-gray-500">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
