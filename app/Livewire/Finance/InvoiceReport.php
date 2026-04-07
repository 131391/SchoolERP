<?php

namespace App\Livewire\Finance;

use App\Models\Invoice;
use Livewire\Component;

class InvoiceReport extends Component
{
    public string $statusFilter = '';

    public function render()
    {
        $query = Invoice::query()->with('student');

        if (auth()->user()?->hasRole('student')) {
            $query->where('student_id', auth()->id());
        }

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        return view('livewire.finance.invoice-report', [
            'invoices' => $query->latest()->get(),
        ]);
    }
}
