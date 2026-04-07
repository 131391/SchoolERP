<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Photo Galleries</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage public image albums for school events.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Gallery
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-4 mb-6">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search galleries..." class="w-full md:max-w-md rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden flex flex-col hover:shadow-lg transition group cursor-pointer" wire:click="viewGallery({{ $gallery->id }})">
                <div class="aspect-[4/3] bg-gray-100 dark:bg-slate-700 relative overflow-hidden">
                    @if($gallery->cover_image)
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex flex-col justify-end p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-white font-bold">{{ $gallery->title }}</span>
                            <span class="bg-black/50 backdrop-blur text-white text-xs px-2 py-1 rounded">{{ $gallery->images_count }} photos</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-slate-700/30 flex justify-between items-center" wire:click.stop>
                    <span class="text-xs {{ $gallery->show_on_website ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-500' }}">
                        {{ $gallery->show_on_website ? 'Visible on Website' : 'Hidden from Website' }}
                    </span>
                    <div class="flex gap-2">
                        <button wire:click="editGallery({{ $gallery->id }})" class="p-1.5 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                        <button wire:click="deleteGallery({{ $gallery->id }})" wire:confirm="Delete gallery and all images?" class="p-1.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700">
                No galleries created.
            </div>
        @endforelse
    </div>
    
    <div class="mt-6">{{ $galleries->links() }}</div>

    {{-- Modal --}}
    @if($showGalleryModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showGalleryModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">{{ $editingGalleryId ? 'Edit' : 'Create' }} Gallery</h3>
                <form wire:submit="saveGallery" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gallery Title *</label>
                        <input wire:model="title" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description *</label>
                        <textarea wire:model="description" rows="3" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200"></textarea>
                        @error('description') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Cover Image {{ $editingGalleryId ? '' : '*' }}</label>
                        <input wire:model="cover_image" type="file" accept="image/*" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 dark:file:bg-indigo-900/20 file:text-indigo-700 dark:file:text-indigo-300 file:text-sm file:font-semibold">
                        @error('cover_image') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-center gap-2 pt-2">
                        <input wire:model="show_on_website" type="checkbox" id="show_ww" class="rounded border-gray-300 text-indigo-600">
                        <label for="show_ww" class="text-sm text-gray-600 dark:text-gray-400">Show on website</label>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" wire:click="$set('showGalleryModal', false)" class="px-5 py-2.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            {{ $editingGalleryId ? 'Update' : 'Create' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
