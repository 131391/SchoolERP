<div class="space-y-6">
    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">{{ session('status') }}</div>
    @endif
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Create Expense</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model="expenseCategoryId" class="rounded-lg border-gray-300">
                <option value="">Category</option>
                @foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
            </select>
            <select wire:model="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Session</option>
                @foreach($sessions as $session)<option value="{{ $session->id }}">{{ $session->name }}</option>@endforeach
            </select>
            <input wire:model="title" type="text" placeholder="Electricity Bill" class="rounded-lg border-gray-300" />
            <input wire:model="amount" type="number" min="0" step="0.01" placeholder="Amount" class="rounded-lg border-gray-300" />
            <input wire:model="date" type="date" class="rounded-lg border-gray-300" />
        </div>
        <div class="mt-4">
            <button wire:click="save" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Create Expense</button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Title</th><th class="py-2 pr-4">Category</th><th class="py-2 pr-4">Amount</th><th class="py-2 pr-4">Date</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $expense->title }}</td>
                        <td class="py-2 pr-4">{{ $expense->category?->name }}</td>
                        <td class="py-2 pr-4">{{ $expense->amount }}</td>
                        <td class="py-2 pr-4">{{ optional($expense->date)->format('Y-m-d') }}</td>
                        <td class="py-2 pr-4"><button wire:click="delete({{ $expense->id }})" class="text-rose-600">Delete</button></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-gray-500">No expenses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
