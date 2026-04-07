<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Payment & Currency Configuration</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure global currency formats and connect payment gateways like Stripe and PayPal.</p>
    </div>

    {{-- System Currency --}}
    <div class="mb-8 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden shadow-sm">
        <div class="border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-700/30 px-6 py-4 flex items-center gap-3">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100">System Currency</h3>
        </div>
        
        <form wire:submit="saveSystemCurrency" class="p-6">
            @if(session('success_currency'))
                <div class="mb-4 text-emerald-600 text-sm font-medium">{{ session('success_currency') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Currency Code</label>
                    <select wire:model="globalCurrency" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        <option value="USD">USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="INR">INR - Indian Rupee</option>
                        <option value="AUD">AUD - Australian Dollar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Symbol Position</label>
                    <select wire:model="globalCurrencyPosition" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                        <option value="left">Left ($100)</option>
                        <option value="right">Right (100$)</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-5 py-2 bg-slate-800 dark:bg-slate-700 text-white text-sm font-semibold rounded-xl transition hover:bg-slate-700">Save Currency</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Stripe Gateway --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden shadow-sm flex flex-col">
            <div class="border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-700/30 px-6 py-4 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 flex items-center gap-2">💳 Stripe</h3>
                <div class="flex items-center">
                    <input wire:model="stripeEnabled" type="checkbox" id="stripe_toggle" class="rounded border-gray-300 text-indigo-600">
                    <label for="stripe_toggle" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Enable</label>
                </div>
            </div>
            
            <form wire:submit="saveStripe" class="p-6 flex-1 flex flex-col">
                @if(session('success_stripe'))
                    <div class="mb-4 text-emerald-600 text-sm font-medium">{{ session('success_stripe') }}</div>
                @endif

                <div class="space-y-4 flex-1">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gateway Currency</label>
                        <input wire:model="stripeCurrency" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Public Key</label>
                        <input wire:model="stripePublicKey" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Secret Key</label>
                        <input wire:model="stripeSecretKey" type="password" placeholder="Leave blank to keep existing" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl transition hover:bg-indigo-700">Save Stripe</button>
                </div>
            </form>
        </div>

        {{-- PayPal Gateway --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden shadow-sm flex flex-col">
            <div class="border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-700/30 px-6 py-4 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 flex items-center gap-2">🅿️ PayPal</h3>
                <div class="flex items-center">
                    <input wire:model="paypalEnabled" type="checkbox" id="paypal_toggle" class="rounded border-gray-300 text-indigo-600">
                    <label for="paypal_toggle" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Enable</label>
                </div>
            </div>
            
            <form wire:submit="savePaypal" class="p-6 flex-1 flex flex-col">
                @if(session('success_paypal'))
                    <div class="mb-4 text-emerald-600 text-sm font-medium">{{ session('success_paypal') }}</div>
                @endif

                <div class="space-y-4 flex-1">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gateway Currency</label>
                        <input wire:model="paypalCurrency" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Business Email</label>
                        <input wire:model="paypalBusinessEmail" type="email" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Client ID</label>
                        <input wire:model="paypalClientId" type="text" class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-gray-200">
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 dark:border-slate-700 flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl transition hover:bg-indigo-700">Save PayPal</button>
                </div>
            </form>
        </div>
    </div>
</div>
