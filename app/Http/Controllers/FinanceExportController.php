<?php

namespace App\Http\Controllers;

use App\Exports\InvoicesExport;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FinanceExportController extends Controller
{
    public function invoicesCsv(Request $request)
    {
        return Excel::download(
            new InvoicesExport($request->only(['status', 'class_id'])),
            'invoices.csv'
        );
    }

    public function invoicesPdf(Request $request)
    {
        $invoices = Invoice::query()
            ->with('student')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->filled('class_id'), fn ($q) => $q->where('school_class_id', (int) $request->input('class_id')))
            ->latest()
            ->get();

        $pdf = Pdf::loadView('finance.exports.invoices-pdf', [
            'invoices' => $invoices,
        ]);

        return $pdf->download('invoices.pdf');
    }
}
