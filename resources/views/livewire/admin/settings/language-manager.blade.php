<div>
    <div class="mb-6 flex flex-col md:flex-row justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Translation Manager</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Translate the interface keys to different languages.</p>
        </div>
        <div class="flex gap-2 items-center">
            <input type="text" wire:model="newLanguageCode" placeholder="e.g. es, pt, ar..." class="rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 w-32 focus:ring-indigo-500">
            <button wire:click="createLanguage" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">Add Lang</button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 text-emerald-700 border-l-4 border-emerald-500 dark:bg-emerald-900/40 dark:text-emerald-300 rounded-lg">
            {{ session('success') }}
        </div>
    @elseif(session('error'))
        <div class="mb-4 p-4 bg-rose-50 text-rose-700 border-l-4 border-rose-500 dark:bg-rose-900/40 dark:text-rose-300 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="col-span-1 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
            <div class="border-b border-gray-100 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50 p-4">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">Languages</h3>
            </div>
            <ul class="divide-y divide-gray-100 dark:divide-slate-700">
                @foreach($languages as $lang)
                    <li>
                        <button wire:click="switchLanguage('{{ $lang['code'] }}')" class="w-full text-left px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition font-medium uppercase {{ $currentLang === $lang['code'] ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-indigo-900/20' : 'text-gray-600 dark:text-gray-400' }}">
                            {{ $lang['code'] }} / Locale
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="col-span-1 md:col-span-3 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700">
            <div class="p-6">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-slate-700 mb-6">
                    <h3 class="font-bold text-gray-800 dark:text-gray-100 text-lg uppercase">{{ $currentLang }} Translations</h3>
                    <button wire:click="saveTranslations" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-sm transition">
                        Save Dictionary
                    </button>
                </div>

                <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-4">
                    @forelse($translations as $key => $value)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center p-3 bg-gray-50 dark:bg-slate-700/30 rounded-xl border border-gray-100 dark:border-slate-700/50 hover:border-indigo-300 transition">
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400 truncate pr-2" title="{{ $key }}">{{ $key }}</label>
                            <input wire:model="translations.{{ $key }}" type="text" class="w-full rounded-lg border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 focus:ring-indigo-500 px-3 py-2 text-sm shadow-sm">
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                            No translation keys found. Edit english.json to seed core phrases.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
