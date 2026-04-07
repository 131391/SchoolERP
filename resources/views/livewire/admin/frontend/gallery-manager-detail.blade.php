<div>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <button wire:click="backToGalleries" class="p-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </button>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $activeGallery->title }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $activeGallery->images->count() }} photos • {{ $activeGallery->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    @if(session('success_images'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm font-medium flex items-center gap-2 shadow-sm">
            {{ session('success_images') }}
        </div>
    @endif

    {{-- Upload Block --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">Add Photos</h3>
        <form wire:submit="uploadImages" class="flex flex-col sm:flex-row items-center gap-4">
            <input wire:model="new_images" type="file" multiple accept="image/*" class="w-full text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 dark:file:bg-indigo-900/20 file:text-indigo-700 dark:file:text-indigo-300 file:text-sm file:font-semibold">
            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition whitespace-nowrap" {{ empty($new_images) ? 'disabled' : '' }}>
                Upload Selected
            </button>
        </form>
        @error('new_images.*') <span class="text-xs text-rose-500 block mt-2">{{ $message }}</span> @enderror
    </div>

    {{-- Photo Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($activeGallery->images as $img)
            <div class="aspect-square bg-gray-100 dark:bg-slate-700 rounded-xl overflow-hidden relative group">
                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <button wire:click="deleteImage({{ $img->id }})" wire:confirm="Delete this photo?" class="p-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg shadow-sm transition transform scale-90 group-hover:scale-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400">
                This gallery is empty. Upload some photos above!
            </div>
        @endforelse
    </div>
</div>
