<div class="space-y-10 animate-fade-in text-on-surface">
    {{-- Header & Create Section --}}
    <div class="bg-surface-container-low rounded-[2rem] p-8 shadow-ambient border-none">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-display font-bold tracking-tight">{{ $editingId ? 'Refine Academic Class' : 'Define New Class' }}</h3>
                <p class="text-sm font-sans text-on-surface-variant/70 mt-1">Structure the student tiers for the current institutional context.</p>
            </div>
            @if($editingId)
                <button wire:click="resetForm" class="text-xs font-display font-extrabold uppercase tracking-[0.2em] text-primary hover:text-on-surface transition-colors">Discard Draft</button>
            @endif
        </div>

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div class="md:col-span-2 space-y-2">
                <x-input-label for="name" :value="__('Class Designation')" class="ml-2" />
                <x-text-input wire:model="name" id="name" type="text" placeholder="e.g. Class 10" class="w-full" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 ml-2" />
            </div>

            <div class="space-y-2">
                <x-input-label for="sortOrder" :value="__('Hierarchy Priority')" class="ml-2" />
                <x-text-input wire:model="sortOrder" id="sortOrder" type="number" min="0" placeholder="0" class="w-full" />
                <x-input-error :messages="$errors->get('sortOrder')" class="mt-2 ml-2" />
            </div>

            <div class="flex justify-end">
                <x-primary-button class="w-full md:w-auto h-12 px-10">
                    {{ $editingId ? __('Update Tier') : __('Forge Class') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    {{-- Data Architecture Section --}}
    <div class="bg-surface rounded-[2.5rem] p-2 overflow-hidden shadow-sm">
        <div class="p-8 pb-4 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-sm group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-on-surface-variant/40 group-focus-within:text-primary transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Filter through classes..." class="w-full bg-surface-container-low border-none rounded-2xl py-3 pl-12 pr-4 text-sm font-sans focus:ring-2 focus:ring-primary/10 transition-all" />
            </div>

            <label class="relative inline-flex items-center cursor-pointer group">
                <input type="checkbox" wire:model.live="showArchived" class="sr-only peer">
                <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                <span class="ms-3 text-[0.65rem] font-sans font-extrabold uppercase tracking-widest text-on-surface-variant group-hover:text-on-surface transition-colors">Reveal Archives</span>
            </label>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2 px-6">
                <thead>
                    <tr class="text-[0.65rem] font-sans font-extrabold uppercase tracking-[0.25em] text-on-surface-variant/50">
                        <th class="px-6 py-4 cursor-pointer hover:text-primary transition-colors" wire:click="sort('name')">Tier Designation</th>
                        <th class="px-6 py-4 cursor-pointer hover:text-primary transition-colors" wire:click="sort('sort_order')">Priority Index</th>
                        <th class="px-6 py-4 text-right">Architectural Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $class)
                        <tr class="group hover:bg-surface-container-low transition-all rounded-2xl overflow-hidden shadow-sm hover:shadow-md">
                            <td class="px-6 py-5">
                                <span class="text-sm font-display font-bold text-on-surface">{{ $class->name }}</span>
                                @if($class->trashed())
                                    <span class="ml-3 px-2 py-0.5 bg-rose-100 text-rose-600 text-[0.6rem] rounded font-black uppercase">Archived</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-sans font-medium text-on-surface-variant/80">{{ $class->sort_order }}</span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if($class->trashed())
                                        <button wire:click="restore({{ $class->id }})" class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Restore Tier">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </button>
                                    @else
                                        <button wire:click="edit({{ $class->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-primary hover:bg-primary hover:text-on-primary transition-all shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <button wire:click="delete({{ $class->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <svg class="h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    <p class="text-sm font-display font-medium uppercase tracking-widest">No Class Tiers Defined</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
