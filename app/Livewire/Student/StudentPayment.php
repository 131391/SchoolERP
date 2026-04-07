<?php

namespace App\Livewire\Student;

use App\Models\Invoice;
use App\Models\PaymentSetting;
use Livewire\Component;

class StudentPayment extends Component
{
    public ?int $invoiceId = null;
    public string $paymentMethod = '';
    public bool $showPaymentModal = false;

    public function selectInvoice(int $id): void
    {
        $this->invoiceId = $id;
        $this->showPaymentModal = true;
    }

    public function processPayment(): void
    {
        $invoice = Invoice::findOrFail($this->invoiceId);

        if ($this->paymentMethod === 'stripe') {
            // Stripe checkout will be handled via JS redirect
            $this->dispatch('initStripeCheckout', invoiceId: $invoice->id);
        } elseif ($this->paymentMethod === 'paypal') {
            // PayPal redirect
            $this->dispatch('initPaypalCheckout', invoiceId: $invoice->id);
        }
    }

    public function render()
    {
        $user = auth()->user();
        $student = $user->student;

        $invoices = $student
            ? Invoice::where('student_id', $student->id)
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $schoolId = $user->school_id;
        $stripeEnabled = PaymentSetting::where('school_id', $schoolId)
            ->where('gateway', 'stripe')
            ->where('key', 'enabled')
            ->where('value', '1')
            ->exists();
        $paypalEnabled = PaymentSetting::where('school_id', $schoolId)
            ->where('gateway', 'paypal')
            ->where('key', 'enabled')
            ->where('value', '1')
            ->exists();

        return view('livewire.student.student-payment', compact('invoices', 'stripeEnabled', 'paypalEnabled'));
    }
}
