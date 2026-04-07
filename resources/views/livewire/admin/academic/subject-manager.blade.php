<div class="space-y-10 animate-fade-in text-on-surface">
    {{-- Header & Create Section --}}
    <div class="bg-surface-container-low rounded-[2rem] p-8 shadow-ambient border-none text-left">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-display font-bold tracking-tight">{{ $editingId ? 'Refine Academic Subject' : 'Curate New Subject' }}</h3>
                <p class="text-sm font-sans text-on-surface-variant/70 mt-1">Define intellectual units within the school curriculum.</p>
            </div>
            @if($editingId)
                <button wire:click="resetForm" class="text-xs font-display font-extrabold uppercase tracking-[0.2em] text-primary hover:text-on-surface transition-colors">Discard Draft</button>
            @endif
        </div>

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div class="space-y-2">
                <x-input-label for="schoolClassId" :value="__('Target Tier')" class="ml-2" />
                <div class="relative group">
                    <select wire:model="schoolClassId" id="schoolClassId" class="w-full bg-surface-container-highest border-none rounded-2xl py-2.5 px-4 text-sm font-sans focus:ring-2 focus:ring-primary/20 appearance-none cursor-pointer group-hover:bg-on-surface/5 transition-all">
                        <option value="">Select Tier</option>
                        @foreach($schoolClasses as $schoolClass)
                            <option value="{{ $schoolClass->id }}">{{ $schoolClass->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/40">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <x-input-label for="academicSessionId" :value="__('Temporal Context')" class="ml-2" />
                <div class="relative group">
                    <select wire:model="academicSessionId" id="academicSessionId" class="w-full bg-surface-container-highest border-none rounded-2xl py-2.5 px-4 text-sm font-sans focus:ring-2 focus:ring-primary/20 appearance-none cursor-pointer group-hover:bg-on-surface/5 transition-all text-on-surface">
                        <option value="">Select Session</option>
                        @foreach($academicSessions as $session)
                            <option value="{{ $session->id }}">{{ $session->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/40 text-on-surface">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <x-input-label for="name" :value="__('Subject Title')" class="ml-2" />
                <x-text-input wire:model="name" id="name" type="text" placeholder="e.g. Mathematics" class="w-full" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 ml-2" />
            </div>

            <div class="flex justify-end">
                <x-primary-button class="w-full md:w-auto h-12 px-10">
                    {{ $editingId ? __('Update Unit') : __('Commit Subject') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    {{-- Data Registry Section --}}
    <div class="bg-surface rounded-[2.5rem] p-2 overflow-hidden shadow-sm">
        <div class="p-8 pb-4 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-sm group">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-on-surface-variant/40 group-focus-within:text-primary transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Filter subjects, tiers, sessions..." class="w-full bg-surface-container-low border-none rounded-2xl py-3 pl-12 pr-4 text-sm font-sans focus:ring-2 focus:ring-primary/10 transition-all" />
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
                        <th class="px-6 py-4">Parent Tier</th>
                        <th class="px-6 py-4">Temporal Shell</th>
                        <th class="px-6 py-4 cursor-pointer hover:text-primary transition-colors" wire:click="sort('name')">Curriculum Unit</th>
                        <th class="px-6 py-4 text-right">Administrative Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subject)
                        <tr class="group hover:bg-surface-container-low transition-all rounded-2xl overflow-hidden shadow-sm hover:shadow-md">
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 bg-primary/5 text-primary text-[0.6rem] font-sans font-extrabold uppercase tracking-widest rounded-lg border border-primary/10">{{ $subject->schoolClass?->name }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-xs font-sans font-bold text-on-surface-variant/70">{{ $subject->academicSession?->name }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-display font-bold text-on-surface tracking-tight">{{ $subject->name }}</span>
                                @if($subject->trashed())
                                    <span class="ml-3 px-2 py-0.5 bg-rose-100 text-rose-600 text-[0.6rem] rounded font-black uppercase">Archived</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if($subject->trashed())
                                        <button wire:click="restore({{ $subject->id }})" class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </button>
                                    @else
                                        <button wire:click="edit({{ $subject->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-primary hover:bg-primary hover:text-on-primary transition-all shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <button wire:click="delete({{ $subject->id }})" class="p-2.5 rounded-xl bg-surface-container-high text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <svg class="h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    <p class="text-sm font-display font-medium uppercase tracking-widest">No Subject Knowledge Discovered</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
