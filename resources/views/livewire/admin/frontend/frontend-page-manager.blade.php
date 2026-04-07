<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Frontend Pages</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage dynamically generated website pages.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Page
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm font-medium flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pages as $page)
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 p-6 flex flex-col hover:shadow-lg transition">
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $page->status === 'published' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' }}">
                        {{ ucfirst($page->status) }}
                    </span>
                    <span class="text-xs text-gray-400 font-mono">/{{ $page->slug }}</span>
                </div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2">{{ $page->title }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-3 mb-6 flex-1">{{ strip_tags($page->content) }}</p>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                    <button wire:click="edit({{ $page->id }})" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 text-sm font-medium">Edit</button>
                    <button wire:click="delete({{ $page->id }})" wire:confirm="Delete this page? This might break website routing if the page is critical." class="text-rose-600 dark:text-rose-400 hover:text-rose-800 text-sm font-medium">Delete</button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700">
                No custom pages defined yet.
            </div>
        @endforelse
    </div>

    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 overflow-y-auto py-8" wire:click.self="$set('showModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-3xl p-6 mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-6">{{ $editingId ? 'Edit' : 'Add' }} Page</h3>
                <form wire:submit="save" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Page Title *</label>
                            <input wire:model.live="title" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('title') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">URL Slug *</label>
                            <input wire:model="slug" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            @error('slug') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Page Content *</label>
                        <div class="mb-1">
                            <span class="text-xs text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 px-2 py-0.5 rounded">Basic HTML supported. In a full release, embed a WYSIWYG editor here.</span>
                        </div>
                        <textarea wire:model="content" rows="10" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 font-mono text-sm"></textarea>
                        @error('content') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Status *</label>
                        <select wire:model="status" class="w-full md:w-1/3 rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" wire:click="$set('showModal', false)" class="px-5 py-2.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 transition">Cancel</button>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                            {{ $editingId ? 'Update' : 'Publish' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
