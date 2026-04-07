<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InvoicesExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly array $filters = [])
    {
    }

    public function collection()
    {
        return Invoice::query()
            ->with('student')
            ->when(isset($this->filters['status']) && $this->filters['status'] !== '', fn ($q) => $q->where('status', $this->filters['status']))
            ->when(isset($this->filters['class_id']) && $this->filters['class_id'] !== '', fn ($q) => $q->where('school_class_id', $this->filters['class_id']))
            ->get()
            ->map(fn (Invoice $invoice) => [
                'id' => $invoice->id,
                'student' => $invoice->student?->name,
                'title' => $invoice->title,
                'total_amount' => $invoice->total_amount,
                'paid_amount' => $invoice->paid_amount,
                'status' => $invoice->status,
                'due_date' => optional($invoice->due_date)->format('Y-m-d'),
            ]);
    }

    public function headings(): array
    {
        return ['ID', 'Student', 'Title', 'Total', 'Paid', 'Status', 'Due Date'];
    }
}
