<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Drivers</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage transport drivers and their details</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Driver
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-4 mb-6">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search drivers..." class="w-full md:max-w-md rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($drivers as $driver)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 p-6 flex flex-col items-center hover:shadow-lg transition">
                <img src="{{ $driver->user->avatar_url }}" alt="{{ $driver->user->name }}" class="w-20 h-20 rounded-full border border-gray-200 dark:border-slate-600 object-cover mb-4">
                <h3 class="font-bold text-gray-800 dark:text-gray-100">{{ $driver->user->name }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $driver->user->phone ?? 'No phone' }}</p>
                <div class="mt-4 flex flex-wrap justify-center gap-1">
                    @forelse($driver->vehicles as $vehicle)
                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 rounded text-xs font-medium">{{ $vehicle->registration_number }}</span>
                    @empty
                        <span class="text-xs text-gray-400">No vehicles</span>
                    @endforelse
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 w-full flex justify-center gap-4">
                    <button wire:click="edit({{ $driver->id }})" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm font-medium">Edit</button>
                    <button wire:click="delete({{ $driver->id }})" wire:confirm="Delete driver?" class="text-rose-600 dark:text-rose-400 hover:underline text-sm font-medium">Delete</button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700">No drivers found.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $drivers->links() }}</div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">{{ $editingId ? 'Edit' : 'Add' }} Driver</h3>
                <form wire:submit="save" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Name *</label>
                            <input wire:model="name" type="text" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('name') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Email *</label>
                            <input wire:model="email" type="email" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('email') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Password {{ $editingId ? '' : '*' }}</label>
                            <input wire:model="password" type="password" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('password') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Phone</label>
                            <input wire:model="phone" type="text" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Gender</label>
                            <select wire:model="gender" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Blood Group</label>
                            <input wire:model="blood_group" type="text" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Address</label>
                        <textarea wire:model="address" rows="2" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Photo</label>
                        <input wire:model="photo" type="file" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 dark:file:bg-indigo-900/20 file:text-indigo-700 dark:file:text-indigo-300 file:text-sm file:font-medium">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t dark:border-slate-700">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            {{ $editingId ? 'Update' : 'Create' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
