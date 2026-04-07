<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Event' : 'Create Event' }}</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input wire:model="title" type="text" placeholder="Event title" class="rounded-lg border-gray-300" />
            <input wire:model="startDate" type="datetime-local" class="rounded-lg border-gray-300" />
            <input wire:model="endDate" type="datetime-local" class="rounded-lg border-gray-300" />
            <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
            <textarea wire:model="description" rows="3" class="rounded-lg border-gray-300 md:col-span-4" placeholder="Event description"></textarea>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Title</th><th class="py-2 pr-4">Start</th><th class="py-2 pr-4">End</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($events as $event)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $event->title }}</td>
                        <td class="py-2 pr-4">{{ optional($event->start_date)->format('Y-m-d H:i') }}</td>
                        <td class="py-2 pr-4">{{ optional($event->end_date)->format('Y-m-d H:i') }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $event->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $event->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No events found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
