<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex gap-3">
            <select wire:model.live="statusFilter" class="rounded-lg border-gray-300">
                <option value="">All Status</option>
                <option value="unpaid">Unpaid</option>
                <option value="partial">Partial</option>
                <option value="paid">Paid</option>
            </select>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Student</th><th class="py-2 pr-4">Title</th><th class="py-2 pr-4">Total</th><th class="py-2 pr-4">Paid</th><th class="py-2 pr-4">Status</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $invoice->student?->name }}</td>
                        <td class="py-2 pr-4">{{ $invoice->title }}</td>
                        <td class="py-2 pr-4">{{ $invoice->total_amount }}</td>
                        <td class="py-2 pr-4">{{ $invoice->paid_amount }}</td>
                        <td class="py-2 pr-4">{{ ucfirst($invoice->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-gray-500">No invoices available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
