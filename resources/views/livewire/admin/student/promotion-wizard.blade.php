<div>
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Student Promotion</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">From Session</label>
                <select wire:model.live="sessionFromId" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
                    <option value="">Select</option>
                    @foreach($sessions as $s)<option value="{{ $s->id }}">{{ $s->name }} {{ $s->is_active ? '(Active)' : '' }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">From Class</label>
                <select wire:model.live="classFromId" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
                    <option value="">Select</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">To Session</label>
                <select wire:model.live="sessionToId" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
                    <option value="">Select</option>
                    @foreach($sessions as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">To Class</label>
                <select wire:model.live="classToId" class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
                    <option value="">Select</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
        </div>
    </div>

    @if($students->count())
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                    <tr>
                        <th class="px-4 py-3 text-left"><input type="checkbox" wire:click="$set('selectedStudents', {{ $students->pluck('id')->toJson() }})" class="rounded border-gray-300 text-indigo-600"></th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">Student</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-gray-300">To Section</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @foreach($students as $student)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30">
                            <td class="px-4 py-3"><input type="checkbox" wire:model="selectedStudents" value="{{ $student->id }}" class="rounded border-gray-300 text-indigo-600"></td>
                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200">{{ $student->user->name }}</td>
                            <td class="px-4 py-3">
                                <select wire:model="sectionMapping.{{ $student->id }}" class="rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 text-sm">
                                    <option value="">Select</option>
                                    @foreach($targetSections as $sec)<option value="{{ $sec->id }}">{{ $sec->name }}</option>@endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4 border-t border-gray-100 dark:border-slate-700 text-right">
                <button wire:click="promote" wire:confirm="Promote selected students?" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    Promote Selected ({{ count($selectedStudents) }})
                </button>
            </div>
        </div>
    @elseif($classFromId && $sessionFromId)
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-12 text-center text-gray-400">No students found in the selected class/session.</div>
    @endif
</div>
