<div class="relative flex items-center gap-3 bg-surface-container-low px-4 py-1.5 rounded-full border-none shadow-sm transition-all hover:bg-surface-container-high group">
    <span class="text-[0.65rem] font-sans font-extrabold uppercase tracking-widest text-on-surface-variant/60">School</span>
    <select 
        wire:model.live="selectedSchoolId"
        class="bg-transparent border-none p-0 pr-8 text-sm font-display font-bold text-on-surface focus:ring-0 focus:outline-none appearance-none cursor-pointer"
        style="appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image: none;"
    >
        @foreach($schools as $school)
            <option value="{{ $school->id }}">{{ $school->name }}</option>
        @endforeach
    </select>
    <div class="absolute right-4 pointer-events-none text-on-surface-variant animate-pulse group-hover:animate-none">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</div>
