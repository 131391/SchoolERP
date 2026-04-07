<div class="flex-1 flex flex-col gap-10">
    <!-- Editorial Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-[10px] font-headline font-black uppercase tracking-[0.2em] text-outline/50 mb-2">
                <span class="text-tertiary">Faculty</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Registry</span>
            </div>
            <h2 class="text-4xl font-black font-headline text-on-surface tracking-tighter">Faculty Management</h2>
            <p class="text-on-surface-variant font-body text-sm max-w-lg">Curate the institutional faculty roster, manage professional credentials, and handle access protocols.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-3 px-6 py-3.5 bg-primary text-on-primary text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl shadow-ambient hover:bg-slate-900 transition-all active:scale-95 group">
            <span class="material-symbols-outlined text-lg group-hover:rotate-90 transition-transform">add</span>
            Add Teacher
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-2xl text-xs font-bold uppercase tracking-widest border-none shadow-sm animate-pulse">
            {{ session('success') }}
        </div>
    @endif

    {{-- Editorial Filter Nexus --}}
    <div class="bg-surface-container-low rounded-[2rem] p-8 space-y-6">
        <div class="flex items-center gap-2 text-[10px] font-headline font-black uppercase tracking-widest text-outline/40">
            <span class="material-symbols-outlined text-sm">filter_alt</span>
            Faculty Search Protocol
        </div>
        <div class="relative group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/40 text-lg group-focus-within:text-tertiary transition-colors">search</span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name, department, or internal ID..." class="w-full pl-12 pr-6 py-4 bg-surface-container-lowest border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 transition-all outline-none shadow-sm">
        </div>
    </div>

    {{-- Main Activity Canvas (The Table) --}}
    <div class="bg-surface-container-lowest rounded-[2.5rem] shadow-ambient overflow-hidden p-2">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-[10px] font-black uppercase tracking-[0.25em] text-outline/40 border-b border-surface-container-low">
                    <th class="px-8 py-6 text-left">Faculty Profile</th>
                    <th class="px-6 py-6 text-left">Department</th>
                    <th class="px-6 py-6 text-left">Internal ID</th>
                    <th class="px-6 py-6 text-center">Status</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr class="group hover:bg-surface-container-low/50 transition-all duration-300">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                <img src="{{ $teacher->user->avatar_url }}" class="w-12 h-12 rounded-2xl object-cover shadow-sm ring-2 ring-surface group-hover:scale-105 transition-transform">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold font-headline text-on-surface tracking-tight leading-tight">{{ $teacher->user->name }}</span>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-tertiary/60">{{ $teacher->designation ?: 'Professional Educator' }}</span>
                                    <span class="text-[9px] font-body text-on-surface-variant/40 mt-0.5">{{ $teacher->user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1.5 bg-surface-container-low rounded-lg text-[10px] font-black uppercase tracking-widest text-on-surface-variant group-hover:bg-surface-container-high transition-colors">
                                {{ $teacher->department?->name ?? 'Unassigned Node' }}
                            </span>
                        </td>
                        <td class="px-6 py-5 text-[10px] font-bold text-on-surface-variant/70 font-mono tracking-tighter">
                            #TC-{{ str_pad($teacher->id, 5, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            <button class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest transition-all {{ $teacher->user->status ? 'bg-emerald-100/50 text-emerald-700' : 'bg-surface-container-high text-on-surface-variant/50' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $teacher->user->status ? 'bg-emerald-500 animate-pulse' : 'bg-outline-variant' }}"></span>
                                {{ $teacher->user->status ? 'Verified' : 'Pending' }}
                            </button>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity translate-x-4 group-hover:translate-x-0 transition-all duration-300">
                                <button wire:click="edit({{ $teacher->id }})" class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-high text-on-surface-variant hover:bg-tertiary hover:text-white transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button wire:click="delete({{ $teacher->id }})" wire:confirm="Execute deletion protocol for this faculty member?" class="w-10 h-10 flex items-center justify-center rounded-xl bg-error-container/20 text-error hover:bg-error hover:text-white transition-all">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-4 text-outline/20">
                                <span class="material-symbols-outlined text-6xl">school</span>
                                <p class="text-sm font-bold tracking-tight text-on-surface-variant/40">No faculty records identified in current directory nexus.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($teachers->hasPages())
            <div class="px-8 py-6 border-t border-surface-container-low">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>

    {{-- Curator Faculty Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" x-transition>
            <div class="absolute inset-0 bg-on-surface/40 backdrop-blur-md" wire:click="$set('showModal', false)"></div>
            
            <div class="relative bg-surface rounded-[2.5rem] shadow-2xl w-full max-w-none max-h-[95vh] overflow-y-auto no-scrollbar p-10 flex flex-col gap-10 border border-white/10">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <div class="text-[10px] font-black uppercase tracking-[0.3em] text-tertiary mb-2">Faculty Onboarding</div>
                        <h3 class="text-3xl font-black font-headline text-on-surface tracking-tighter">{{ $editingId ? 'Modify' : 'Initialize' }} Faculty Profile</h3>
                        <p class="text-xs text-on-surface-variant max-w-md">Curate the professional credentials and institutional placement markers.</p>
                    </div>
                    <button wire:click="$set('showModal', false)" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-surface-container-low hover:bg-surface-container-high transition-all">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-12">
                    <!-- Section: Professional Identity -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center font-black text-[10px] text-primary">01</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Faculty Identity Nexus</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Legal Name</label>
                                <input wire:model="name" type="text" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('name') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Email Nexus</label>
                                <input wire:model="email" type="email" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('email') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Access Protocol (Password)</label>
                                <input wire:model="password" type="password" placeholder="{{ $editingId ? '••••••••' : 'Initialize password' }}" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('password') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Contact Protocol (Phone)</label>
                                <input wire:model="phone" type="text" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Section: Academic Assignment -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-tertiary/10 flex items-center justify-center font-black text-[10px] text-tertiary">02</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Institutional Placement</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Department Node</label>
                                <select wire:model="department_id" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)<option value="{{ $dept->id }}">{{ $dept->name }}</option>@endforeach
                                </select>
                                @error('department_id') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2 lg:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Designation Label</label>
                                <input wire:model="designation" type="text" placeholder="e.g. Senior Faculty Advisor" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Section: Biographical Metadata -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center font-black text-[10px] text-on-surface">03</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Professional Metadata</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Gender Protocol</label>
                                <select wire:model="gender" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                    <option value="">Select</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Blood Registry</label>
                                <input wire:model="blood_group" type="text" placeholder="e.g. B+" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Professional Narrative (About)</label>
                                <textarea wire:model="about" rows="3" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none"></textarea>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 bg-surface-container-low p-6 rounded-[1.5rem] border border-surface-container-high shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="relative inline-flex items-center cursor-pointer">
                                    <input wire:model="show_on_website" type="checkbox" id="showWeb" class="sr-only peer">
                                    <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-tertiary"></div>
                                </div>
                                <div class="flex flex-col">
                                    <label for="showWeb" class="text-[10px] font-black uppercase tracking-widest text-on-surface">External Visibility</label>
                                    <span class="text-[9px] text-on-surface-variant/50 font-body">Authorize faculty display on public institutional portal</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex items-center justify-between pt-10 border-t border-surface-container-low">
                        <div class="flex items-center gap-6">
                            <div class="relative group">
                                <div class="w-20 h-20 bg-surface-container-low rounded-2xl flex items-center justify-center overflow-hidden border-2 border-dashed border-outline-variant/30 hover:border-tertiary transition-colors">
                                    @if($photo)
                                        <img src="{{ url($photo) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="material-symbols-outlined text-outline/30 text-3xl">account_circle</span>
                                    @endif
                                </div>
                                <label class="absolute -bottom-2 -right-2 w-8 h-8 bg-tertiary text-white rounded-xl flex items-center justify-center cursor-pointer shadow-lg hover:bg-slate-900 transition-all scale-0 group-hover:scale-100">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                    <input type="file" wire:model="photo" class="hidden">
                                </label>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-black uppercase tracking-widest text-on-surface">Faculty Portrait</span>
                                <span class="text-[9px] text-on-surface-variant/40 font-mono tracking-tighter">AUTHENTICATION PORTRAIT / MAX 2MB</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <button type="button" wire:click="$set('showModal', false)" class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant hover:text-on-surface transition-colors">Abort</button>
                            <button type="submit" class="px-10 py-4 bg-primary text-on-primary rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg hover:bg-slate-900 transition-all active:translate-y-0.5">
                                {{ $editingId ? 'Validate Changes' : 'Initialize Faculty' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
