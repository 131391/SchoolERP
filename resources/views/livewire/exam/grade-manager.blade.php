<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Grade' : 'Create Grade' }}</h3>
        <form wire:submit="save" class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <input wire:model="name" type="text" placeholder="A+" class="rounded-lg border-gray-300" />
            <input wire:model="gradePoint" type="number" step="0.01" min="0" max="10" placeholder="4.00" class="rounded-lg border-gray-300" />
            <input wire:model="markFrom" type="number" step="0.01" min="0" max="100" placeholder="80" class="rounded-lg border-gray-300" />
            <input wire:model="markUpto" type="number" step="0.01" min="0" max="100" placeholder="100" class="rounded-lg border-gray-300" />
            <input wire:model="comment" type="text" placeholder="Excellent" class="rounded-lg border-gray-300" />
            @error('name') <p class="text-sm text-rose-600 md:col-span-5">{{ $message }}</p> @enderror
            <div class="md:col-span-5 flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
                @if($editingId)
                    <button type="button" wire:click="resetForm" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Grade</th><th class="py-2 pr-4">Point</th><th class="py-2 pr-4">Range</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($grades as $grade)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $grade->name }}</td>
                        <td class="py-2 pr-4">{{ $grade->grade_point }}</td>
                        <td class="py-2 pr-4">{{ $grade->mark_from }} - {{ $grade->mark_upto }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $grade->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $grade->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-gray-500">No grades configured.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
