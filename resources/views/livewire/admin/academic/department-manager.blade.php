<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Department' : 'Create Department' }}</h3>
        <form wire:submit="save" class="mt-4 flex gap-3">
            <input wire:model="name" type="text" placeholder="Science" class="rounded-lg border-gray-300 w-full" />
            @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
            @if($editingId)
                <button type="button" wire:click="resetForm" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
            @endif
        </form>
    </div>

    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="mb-4 flex gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search departments..." class="rounded-lg border-gray-300 w-full md:w-80" />
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" wire:model.live="showArchived" class="rounded border-gray-300" />
                Show archived
            </label>
        </div>
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4"><button wire:click="sort('name')" class="hover:underline">Name</button></th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($departments as $department)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $department->name }}</td>
                        <td class="py-2 pr-4">
                            @if($department->trashed())
                                <button wire:click="restore({{ $department->id }})" class="text-emerald-600">Restore</button>
                            @else
                                <button wire:click="edit({{ $department->id }})" class="text-indigo-600 mr-3">Edit</button>
                                <button wire:click="delete({{ $department->id }})" class="text-rose-600">Archive</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="py-4 text-gray-500">No departments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
