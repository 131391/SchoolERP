<div>
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">My Invoices</h2>

    <div class="grid gap-4">
        @forelse($invoices as $invoice)
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-5 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-800 dark:text-gray-200">{{ $invoice->title }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $invoice->created_at->format('M d, Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-gray-800 dark:text-gray-200">${{ number_format($invoice->total_amount, 2) }}</p>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $invoice->status === 'paid' ? 'bg-emerald-100 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300' : ($invoice->status === 'partial' ? 'bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300' : 'bg-rose-100 dark:bg-rose-900/20 text-rose-700 dark:text-rose-300') }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                    @if($invoice->status !== 'paid')
                        <button wire:click="selectInvoice({{ $invoice->id }})" class="ml-2 px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition">Pay Now</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-12 text-center text-gray-400">No invoices.</div>
        @endforelse
    </div>

    @if($showPaymentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40" wire:click.self="$set('showPaymentModal', false)">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-6 mx-4">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">Select Payment Method</h3>
                <div class="space-y-3">
                    @if($stripeEnabled)
                        <button wire:click="$set('paymentMethod', 'stripe')" class="w-full flex items-center gap-3 p-4 border-2 rounded-xl transition {{ $paymentMethod === 'stripe' ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-900/20' : 'border-gray-200 dark:border-slate-600 hover:border-indigo-300' }}">
                            <span class="font-semibold text-gray-800 dark:text-gray-200">💳 Stripe</span>
                        </button>
                    @endif
                    @if($paypalEnabled)
                        <button wire:click="$set('paymentMethod', 'paypal')" class="w-full flex items-center gap-3 p-4 border-2 rounded-xl transition {{ $paymentMethod === 'paypal' ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-900/20' : 'border-gray-200 dark:border-slate-600 hover:border-indigo-300' }}">
                            <span class="font-semibold text-gray-800 dark:text-gray-200">🅿️ PayPal</span>
                        </button>
                    @endif
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button wire:click="$set('showPaymentModal', false)" class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400">Cancel</button>
                    <button wire:click="processPayment" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl" {{ !$paymentMethod ? 'disabled' : '' }}>
                        Proceed
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
