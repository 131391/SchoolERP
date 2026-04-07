<div class="space-y-10 animate-fade-in">
    {{-- Header & Create Section --}}
    <div class="bg-surface-container-low rounded-[2rem] p-8 shadow-ambient border-none">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-display font-bold text-on-surface tracking-tight">{{ $editingId ? 'Refine Academic Cycle' : 'Initialize New Session' }}</h3>
                <p class="text-sm font-sans text-on-surface-variant/70 mt-1">Institutional timeline configuration for {{ config('app.name') }}</p>
            </div>
            @if($editingId)
                <button wire:click="resetForm" class="text-xs font-display font-extrabold uppercase tracking-[0.2em] text-primary hover:text-on-surface transition-colors">Discard Changes</button>
            @endif
        </div>

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div class="md:col-span-2 space-y-2">
                <x-input-label for="name" :value="__('Session Designation')" class="ml-2" />
                <x-text-input wire:model="name" id="name" type="text" placeholder="e.g. 2026 - 2027" class="w-full" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 ml-2" />
            </div>

            <div class="flex items-center h-12 pb-1">
                <label class="relative inline-flex items-center cursor-pointer group">
                    <input type="checkbox" wire:model="isActive" class="sr-only peer">
                    <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    <span class="ms-3 text-sm font-sans font-bold text-on-surface-variant group-hover:text-on-surface transition-colors">Active Protocol</span>
                </label>
            </div>

            <div class="flex justify-end">
                <x-primary-button class="w-full md:w-auto h-12 px-10">
                    {{ $editingId ? __('Update Cycle') : __('Activate Session') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    {{-- Data Architecture Section --}}
    <div class="bg-surface rounded-[2.5rem] p-2 overflow-hidden shadow-sm">
        <div class="p-8 pb-4 flex items-center justify-between">
            <div class="relative w-full max-w-sm group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-on-surface-variant/40 group-focus-within:text-primary transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Filter through timelines..." class="w-full bg-surface-container-low border-none rounded-2xl py-3 pl-12 pr-4 text-sm font-sans focus:ring-2 focus:ring-primary/10 transition-all" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2 px-6">
                <thead>
                    <tr class="text-[0.65rem] font-sans font-extrabold uppercase tracking-[0.25em] text-on-surface-variant/50">
                        <th class="px-6 py-4 cursor-pointer hover:text-primary transition-colors" wire:click="sort('name')">Temporal Designation</th>
                        <th class="px-6 py-4 cursor-pointer hover:text-primary transition-colors" wire:click="sort('is_active')">Operational Status</th>
                        <th class="px-6 py-4 text-right">Architectural Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr class="group hover:bg-surface-container-low transition-all rounded-2xl overflow-hidden shadow-sm hover:shadow-md">
                            <td class="px-6 py-5">
                                <span class="text-sm font-display font-bold text-on-surface">{{ $session->name }}</span>
                            </td>
                            <td class="px-6 py-5">
                                @if($session->is_active)
                                    <span class="inline-flex items-center px-3 py-1 bg-primary/10 text-primary text-[0.6rem] font-sans font-black uppercase tracking-widest rounded-full">Primary Context</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 bg-surface-container-highest text-on-surface-variant/60 text-[0.6rem] font-sans font-bold uppercase tracking-widest rounded-full">Archived</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="edit({{ $session->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-primary hover:bg-primary hover:text-on-primary transition-all shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button wire:click="delete({{ $session->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <svg class="h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-sm font-display font-medium uppercase tracking-widest">No Temporal History Discovered</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
