<div class="flex-1 flex flex-col gap-10 w-full px-8 lg:px-12 py-10">
    <!-- Editorial Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-[10px] font-headline font-black uppercase tracking-[0.2em] text-outline/50 mb-2">
                <span class="text-tertiary">Academic</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Registry</span>
            </div>
            <h2 class="text-4xl font-black font-headline text-on-surface tracking-tighter">Student Directory</h2>
            <p class="text-on-surface-variant font-body text-sm">Manage the institutional registry of students, handle enrolments, and curate profile metadata.</p>
        </div>
        <button wire:click="openCreate" class="inline-flex items-center gap-3 px-6 py-3.5 bg-primary text-on-primary text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl shadow-ambient hover:bg-slate-900 transition-all active:scale-95 group">
            <span class="material-symbols-outlined text-lg group-hover:rotate-90 transition-transform">add</span>
            Add Student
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
            <span class="material-symbols-outlined text-sm">filter_list</span>
            Query Parameters
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="space-y-1.5">
                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Class Shell</label>
                <select wire:model.live="filterClassId" class="w-full bg-surface-container-lowest border-none rounded-xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-4 py-3 transition-all outline-none shadow-sm">
                    <option value="">All Academic Classes</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Section Node</label>
                <select wire:model.live="filterSectionId" class="w-full bg-surface-container-lowest border-none rounded-xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-4 py-3 transition-all outline-none shadow-sm" {{ !$filterClassId ? 'disabled' : '' }}>
                    <option value="">All Sections</option>
                    @foreach($filterSections as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="md:col-span-2 space-y-1.5">
                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Search Nexus</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/40 text-lg group-focus-within:text-tertiary transition-colors">search</span>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Name, UID, or Email Protocol..." class="w-full pl-12 pr-6 py-3 bg-surface-container-lowest border-none rounded-xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 transition-all outline-none shadow-sm">
                </div>
            </div>
        </div>
    </div>

    {{-- Main Activity Canvas (The Table) --}}
    <div class="bg-surface-container-lowest rounded-[2.5rem] shadow-ambient overflow-hidden p-2">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-[10px] font-black uppercase tracking-[0.25em] text-outline/40 border-b border-surface-container-low">
                    <th class="px-8 py-6 text-left">Internal Profile</th>
                    <th class="px-6 py-6 text-left">UID Code</th>
                    <th class="px-6 py-6 text-left">Academic Node</th>
                    <th class="px-6 py-6 text-left">Parental Proxy</th>
                    <th class="px-6 py-6 text-center">Status</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    @php $enrolment = $student->enrolments->first(); @endphp
                    <tr class="group hover:bg-surface-container-low/50 transition-all duration-300">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name) }}&color=545f74&background=f0f4f7" class="w-10 h-10 rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold font-headline text-on-surface tracking-tight leading-tight">{{ $student->user->name }}</span>
                                    <span class="text-[10px] font-body text-on-surface-variant/60">{{ $student->user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1.5 bg-surface-container-low rounded-lg text-[10px] font-black font-mono text-on-surface-variant group-hover:bg-surface-container-high transition-colors">
                                {{ $student->code }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-on-surface">{{ $enrolment?->schoolClass?->name ?? 'Unassigned' }}</span>
                                <span class="text-[10px] font-black uppercase tracking-widest text-tertiary/60">{{ $enrolment?->section?->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-[10px] font-bold text-on-surface-variant/70 italic">
                            {{ $student->parentProfile?->user?->name ?? 'Pending Proxy' }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            <button wire:click="toggleStatus({{ $student->id }})" class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest transition-all {{ $student->user->status ? 'bg-emerald-100/50 text-emerald-700' : 'bg-surface-container-high text-on-surface-variant/50' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $student->user->status ? 'bg-emerald-500 animate-pulse' : 'bg-outline-variant' }}"></span>
                                {{ $student->user->status ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity translate-x-4 group-hover:translate-x-0 transition-all duration-300">
                                <button wire:click="edit({{ $student->id }})" class="w-9 h-9 flex items-center justify-center rounded-xl bg-surface-container-high text-on-surface-variant hover:bg-tertiary hover:text-white transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button wire:click="delete({{ $student->id }})" wire:confirm="Execute deletion protocol for this student?" class="w-9 h-9 flex items-center justify-center rounded-xl bg-error-container/20 text-error hover:bg-error hover:text-white transition-all">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-4 text-outline/20">
                                <span class="material-symbols-outlined text-6xl">person_search</span>
                                <p class="text-sm font-bold tracking-tight text-on-surface-variant/40">No student protocols identified in current query nexus.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())
            <div class="px-8 py-6 border-t border-surface-container-low">
                {{ $students->links() }}
            </div>
        @endif
    </div>

    {{-- Curator Admission Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" x-transition>
            <div class="absolute inset-0 bg-on-surface/40 backdrop-blur-md" wire:click="$set('showModal', false)"></div>
            
            <div class="relative bg-surface rounded-[2.5rem] shadow-2xl w-full max-w-none max-h-[90vh] overflow-y-auto no-scrollbar p-10 flex flex-col gap-10">
                <div class="flex items-start justify-between">
                    <div class="space-y-1">
                        <div class="text-[10px] font-black uppercase tracking-[0.3em] text-tertiary mb-2">Registry Protocol</div>
                        <h3 class="text-3xl font-black font-headline text-on-surface tracking-tighter">{{ $editingId ? 'Modify' : 'Initialize' }} Student Profile</h3>
                        <p class="text-xs text-on-surface-variant">Ensure all metadata aligns with official documentation for institutional consistency.</p>
                    </div>
                    <button wire:click="$set('showModal', false)" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-surface-container-low hover:bg-surface-container-high transition-all">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-12">
                    <!-- Section: Core Identity -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center font-black text-[10px] text-primary">01</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Core Identity Nexus</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Full Legal Name</label>
                                <input wire:model="name" type="text" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('name') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Email Nexus</label>
                                <input wire:model="email" type="email" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('email') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Access Credential</label>
                                <input wire:model="password" type="password" placeholder="{{ $editingId ? '••••••••' : 'Initialize password' }}" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                @error('password') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Academic Placement -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-tertiary/10 flex items-center justify-center font-black text-[10px] text-tertiary">02</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Academic Placement</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Class Assignment</label>
                                <select wire:model.live="class_id" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                    <option value="">Select Target Class</option>
                                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                                </select>
                                @error('class_id') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Section Node</label>
                                <select wire:model="section_id" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none" {{ !$class_id ? 'disabled' : '' }}>
                                    <option value="">Select Target Section</option>
                                    @foreach($formSections as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                                </select>
                                @error('section_id') <span class="text-[10px] font-bold text-error ml-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Biographical Metadata -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-surface-container-low pb-4">
                            <span class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center font-black text-[10px] text-on-surface">03</span>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-on-surface-variant/60">Biographical Metadata</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Contact Phone</label>
                                <input wire:model="phone" type="text" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Temporal Birth</label>
                                <input wire:model="birthday" type="date" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Gender Identity</label>
                                <select wire:model="gender" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                                    <option value="">Unspecified</option>
                                    <option value="male">Male Protocol</option>
                                    <option value="female">Female Protocol</option>
                                    <option value="other">Non-Binary / Other</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-on-surface-variant/60 ml-1">Blood Type</label>
                                <input wire:model="blood_group" type="text" placeholder="e.g. O+" class="w-full bg-surface-container-low border-none rounded-2xl text-sm font-body focus:ring-2 focus:ring-tertiary/20 px-6 py-4 transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex items-center justify-between pt-10 border-t border-surface-container-low">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-surface-container-low rounded-2xl flex items-center justify-center overflow-hidden">
                                @if($photo)
                                    <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-outline/30">add_a_photo</span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="cursor-pointer text-[10px] font-black uppercase tracking-widest text-tertiary hover:opacity-70 transition-opacity">
                                    Upload Profile Asset
                                    <input type="file" wire:model="photo" class="hidden">
                                </label>
                                <span class="text-[9px] text-on-surface-variant/40 font-mono">JPG, PNG / Max 2MB</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <button type="button" wire:click="$set('showModal', false)" class="px-8 py-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant hover:text-on-surface transition-colors">Abort</button>
                            <button type="submit" class="px-10 py-4 bg-primary text-on-primary rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg hover:bg-slate-900 transition-all active:translate-y-0.5">
                                {{ $editingId ? 'Validate Changes' : 'Execute Admission' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
