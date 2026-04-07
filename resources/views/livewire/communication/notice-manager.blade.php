<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">{{ $editingId ? 'Edit Notice' : 'Create Notice' }}</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Session</option>
                @foreach($sessions as $session)<option value="{{ $session->id }}">{{ $session->name }}</option>@endforeach
            </select>
            <input wire:model="title" type="text" placeholder="Notice title" class="rounded-lg border-gray-300 md:col-span-2" />
            <input wire:model="date" type="date" class="rounded-lg border-gray-300" />
            <label class="inline-flex items-center gap-2"><input type="checkbox" wire:model="showOnWebsite" class="rounded border-gray-300" /><span>Show on website</span></label>
            <textarea wire:model="body" rows="3" class="rounded-lg border-gray-300 md:col-span-5" placeholder="Notice details"></textarea>
            <div class="md:col-span-5">
                <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">{{ $editingId ? 'Update' : 'Create' }}</button>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Date</th><th class="py-2 pr-4">Title</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($notices as $notice)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ optional($notice->date)->format('Y-m-d') }}</td>
                        <td class="py-2 pr-4">{{ $notice->title }}</td>
                        <td class="py-2 pr-4">
                            <button wire:click="edit({{ $notice->id }})" class="text-indigo-600 mr-3">Edit</button>
                            <button wire:click="delete({{ $notice->id }})" class="text-rose-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-gray-500">No notices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
