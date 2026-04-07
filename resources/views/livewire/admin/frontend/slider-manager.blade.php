<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Hero Sliders</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage images for the homepage carousel.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Image
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm font-medium flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($sliders as $slider)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden flex flex-col hover:shadow-lg transition">
                <div class="aspect-video bg-gray-100 dark:bg-slate-700 relative">
                    @if($slider->image_path)
                        <img src="{{ asset('storage/' . $slider->image_path) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2">{{ $slider->title }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 flex-1">{{ $slider->description }}</p>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button wire:click="edit({{ $slider->id }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-sm font-medium">Edit</button>
                        <button wire:click="delete({{ $slider->id }})" wire:confirm="Delete this slider?" class="text-rose-600 dark:text-rose-400 hover:text-rose-800 text-sm font-medium">Delete</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700">
                No hero slides found. Add some to make your homepage vibrant!
            </div>
        @endforelse
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">{{ $editingId ? 'Edit' : 'Add' }} Slide</h3>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Slide Title *</label>
                        <input wire:model="title" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description *</label>
                        <textarea wire:model="description" rows="2" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200"></textarea>
                        @error('description') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Slide Image {{ $editingId ? '' : '*' }}</label>
                        <input wire:model="image" type="file" accept="image/*" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 dark:file:bg-indigo-900/20 file:text-indigo-700 dark:file:text-indigo-300 file:text-sm file:font-semibold">
                        @error('image') <span class="text-xs text-rose-500 block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" wire:click="$set('showModal', false)" class="px-5 py-2.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            {{ $editingId ? 'Update' : 'Upload' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
