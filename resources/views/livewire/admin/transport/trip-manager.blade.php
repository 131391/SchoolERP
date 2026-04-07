<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Transport Routes & Trips</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage school bus routes and fares</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Trip Route
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-4 mb-6">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search routes..." class="w-full md:max-w-md rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-slate-700/50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Route Title</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Vehicle Assigned</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Driver Contact</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Monthly Fare</th>
                    <th class="px-4 py-3 text-right font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                @forelse($trips as $trip)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-200">{{ $trip->title }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                            {{ $trip->vehicle?->registration_number ?? 'No Vehicle' }} 
                            @if($trip->vehicle)
                                <span class="text-xs text-gray-400">({{ $trip->vehicle->capacity }} seats)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                            @if($trip->vehicle && $trip->vehicle->driver)
                                {{ $trip->vehicle->driver->user->name }}
                                <div class="text-xs text-gray-400">{{ $trip->vehicle->driver->user->phone }}</div>
                            @else
                                <span class="text-gray-400 text-xs">No driver assigned</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-emerald-600 dark:text-emerald-400">
                            ${{ number_format($trip->route_fare, 2) }}
                        </td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <button wire:click="edit({{ $trip->id }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-xs font-medium">Edit</button>
                            <button wire:click="delete({{ $trip->id }})" wire:confirm="Delete this trip?" class="text-rose-600 dark:text-rose-400 hover:text-rose-800 text-xs font-medium">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No routes found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-gray-100 dark:border-slate-700">{{ $trips->links() }}</div>
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">{{ $editingId ? 'Edit' : 'Add' }} Trip Route</h3>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Route Title *</label>
                        <input wire:model="title" type="text" placeholder="e.g. Downtown to School via Main St" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Monthly Fare *</label>
                            <input wire:model="route_fare" type="number" step="0.01" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('route_fare') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Assign Vehicle *</label>
                            <select wire:model="vehicle_id" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                                <option value="">Select a vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} ({{ $vehicle->capacity }} seats)</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-2">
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
