<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Classroom' : 'Create Classroom' }}</h3>
        <form wire:submit="save" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
            <input wire:model="name" type="text" placeholder="Room 101" class="rounded-lg border-gray-300" />
            <input wire:model="capacity" type="number" min="1" placeholder="Capacity" class="rounded-lg border-gray-300" />
            @error('name') <p class="text-sm text-rose-600 md:col-span-3">{{ $message }}</p> @enderror
            <div class="flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
                @if($editingId)
                    <button type="button" wire:click="resetForm" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="mb-4 flex gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search classrooms..." class="rounded-lg border-gray-300 w-full md:w-80" />
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" wire:model.live="showArchived" class="rounded border-gray-300" />
                Show archived
            </label>
        </div>
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4"><button wire:click="sort('name')" class="hover:underline">Name</button></th><th class="py-2 pr-4"><button wire:click="sort('capacity')" class="hover:underline">Capacity</button></th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $room->name }}</td>
                        <td class="py-2 pr-4">{{ $room->capacity ?? '-' }}</td>
                        <td class="py-2 pr-4">
                            @if($room->trashed())
                                <button wire:click="restore({{ $room->id }})" class="text-emerald-600">Restore</button>
                            @else
                                <button wire:click="edit({{ $room->id }})" class="text-indigo-600 mr-3">Edit</button>
                                <button wire:click="delete({{ $room->id }})" class="text-rose-600">Archive</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-gray-500">No classrooms yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
