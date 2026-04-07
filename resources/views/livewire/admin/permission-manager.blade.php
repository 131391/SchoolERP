<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Permission Matrix</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure feature access across different user roles. Changes save automatically.</p>
    </div>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-4 p-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-xl text-sm transition">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 overflow-x-auto shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-slate-700/50">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold text-gray-600 dark:text-gray-300 whitespace-nowrap sticky left-0 bg-gray-50 dark:bg-slate-800 z-10 border-r border-gray-200 dark:border-slate-700">Features / Permissions</th>
                    @foreach($roles as $role)
                        <th class="px-6 py-4 text-center font-semibold text-gray-600 dark:text-gray-300 capitalize border-b border-gray-200 dark:border-slate-700">{{ $role->name }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                @foreach($permissions as $permission)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition">
                        <td class="px-6 py-3 font-medium text-gray-800 dark:text-gray-200 sticky left-0 bg-white dark:bg-slate-800 border-r border-gray-200 dark:border-slate-700">
                            {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                        </td>
                        @foreach($roles as $role)
                            <td class="px-6 py-3 text-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           wire:model.live="rolePermissions.{{ $role->id }}.{{ $permission->id }}" 
                                           wire:change="togglePermission({{ $role->id }}, {{ $permission->id }})"
                                           value="{{ $permission->id }}"
                                           class="form-checkbox h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 dark:bg-slate-700 dark:border-slate-600 dark:checked:bg-indigo-500 transition duration-150 ease-in-out">
                                </label>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($permissions->isEmpty())
            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                No permissions have been seeded yet in the database.
            </div>
        @endif
    </div>
</div>
