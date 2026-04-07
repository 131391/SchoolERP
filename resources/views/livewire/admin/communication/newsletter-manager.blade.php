<div class="max-w-none ">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Mass Email Newsletter</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Send important updates instantly to targeted groups via email.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-800 dark:text-emerald-300 rounded-xl text-sm transition">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 p-6">
        <form wire:submit="sendNewsletter" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Target Audience</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="audience" value="all" class="peer sr-only">
                        <div class="rounded-xl border border-gray-200 dark:border-slate-600 px-4 py-3 text-center hover:bg-gray-50 dark:hover:bg-slate-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/40 peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300 transition">
                            <span class="block text-sm font-semibold">Everyone</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="audience" value="teachers" class="peer sr-only">
                        <div class="rounded-xl border border-gray-200 dark:border-slate-600 px-4 py-3 text-center hover:bg-gray-50 dark:hover:bg-slate-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/40 peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300 transition">
                            <span class="block text-sm font-semibold">Staff/Teachers</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="audience" value="parents" class="peer sr-only">
                        <div class="rounded-xl border border-gray-200 dark:border-slate-600 px-4 py-3 text-center hover:bg-gray-50 dark:hover:bg-slate-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/40 peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300 transition">
                            <span class="block text-sm font-semibold">Parents</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="audience" value="students" class="peer sr-only">
                        <div class="rounded-xl border border-gray-200 dark:border-slate-600 px-4 py-3 text-center hover:bg-gray-50 dark:hover:bg-slate-700 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-900/40 peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300 transition">
                            <span class="block text-sm font-semibold">Students</span>
                        </div>
                    </label>
                </div>
                @error('audience') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email Subject line</label>
                <input wire:model="subject" type="text" placeholder="e.g. Important update regarding upcoming holidays" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500">
                @error('subject') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Message Content</label>
                <textarea wire:model="messageContent" rows="8" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Type your email content here..."></textarea>
                @error('messageContent') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-end border-t border-gray-100 dark:border-slate-700 pt-5">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-sm transition inline-flex items-center gap-2" wire:loading.attr="disabled">
                    <svg wire:loading.remove wire:target="sendNewsletter" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <svg wire:loading wire:target="sendNewsletter" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Process Blast Queue
                </button>
            </div>
        </form>
    </div>
</div>
