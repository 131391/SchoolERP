<div class="space-y-6">
    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">{{ session('status') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Create Single Invoice</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-4">
            <select wire:model="studentId" class="rounded-lg border-gray-300">
                <option value="">Student</option>
                @foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }}</option>@endforeach
            </select>
            <input wire:model="title" type="text" placeholder="Tuition Fee" class="rounded-lg border-gray-300" />
            <input wire:model="totalAmount" type="number" min="0" step="0.01" placeholder="Amount" class="rounded-lg border-gray-300" />
            <input wire:model="dueDate" type="date" class="rounded-lg border-gray-300" />
            <button wire:click="createSingle" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Create</button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800">Mass Invoice Generation</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-6 gap-4">
            <select wire:model.live="academicSessionId" class="rounded-lg border-gray-300">
                <option value="">Session</option>
                @foreach($sessions as $session)<option value="{{ $session->id }}">{{ $session->name }}</option>@endforeach
            </select>
            <select wire:model.live="schoolClassId" class="rounded-lg border-gray-300">
                <option value="">Class</option>
                @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach
            </select>
            <select wire:model="sectionId" class="rounded-lg border-gray-300">
                <option value="">Section</option>
                @foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->name }}</option>@endforeach
            </select>
            <input wire:model="title" type="text" placeholder="Fee title" class="rounded-lg border-gray-300" />
            <input wire:model="totalAmount" type="number" min="0" step="0.01" placeholder="Amount" class="rounded-lg border-gray-300" />
            <button wire:click="createMass" class="px-4 py-2 bg-emerald-600 text-white rounded-lg">Generate</button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="mb-4 flex gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search invoices..." class="rounded-lg border-gray-300 w-full md:w-80" />
            <select wire:model.live="statusFilter" class="rounded-lg border-gray-300">
                <option value="">All Status</option>
                <option value="unpaid">Unpaid</option>
                <option value="partial">Partial</option>
                <option value="paid">Paid</option>
            </select>
        </div>
        <table class="min-w-full text-sm">
            <thead><tr class="border-b text-left"><th class="py-2 pr-4">Student</th><th class="py-2 pr-4">Title</th><th class="py-2 pr-4">Total</th><th class="py-2 pr-4">Paid</th><th class="py-2 pr-4">Status</th><th class="py-2 pr-4">Action</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr class="border-b">
                        <td class="py-2 pr-4">{{ $invoice->student?->name }}</td>
                        <td class="py-2 pr-4">{{ $invoice->title }}</td>
                        <td class="py-2 pr-4">{{ $invoice->total_amount }}</td>
                        <td class="py-2 pr-4">{{ $invoice->paid_amount }}</td>
                        <td class="py-2 pr-4">{{ ucfirst($invoice->status) }}</td>
                        <td class="py-2 pr-4"><button wire:click="delete({{ $invoice->id }})" class="text-rose-600">Delete</button></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-gray-500">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
