<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\PaymentSetting;
use Stripe\Stripe;
use Stripe\Charge;

class PaymentService
{
    /**
     * Process a Stripe payment.
     */
    public function processStripe(string $tokenId, Invoice $invoice, float $amount): array
    {
        $settings = PaymentSetting::getForGateway($invoice->school_id, 'stripe');
        $secretKey = $settings['secret_key'] ?? '';

        Stripe::setApiKey($secretKey);

        try {
            $charge = Charge::create([
                'amount' => (int) ($amount * 100), // cents
                'currency' => $settings['currency'] ?? 'usd',
                'source' => $tokenId,
                'description' => "Invoice #{$invoice->id}: {$invoice->title}",
            ]);

            $this->handlePaymentSuccess($invoice, 'stripe', $amount, $charge->id);

            return ['success' => true, 'reference' => $charge->id];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get PayPal checkout URL.
     */
    public function getPaypalCheckoutUrl(Invoice $invoice): string
    {
        $settings = PaymentSetting::getForGateway($invoice->school_id, 'paypal');
        $businessEmail = $settings['business_email'] ?? '';
        $currency = $settings['currency'] ?? 'USD';

        $params = http_build_query([
            'cmd' => '_xclick',
            'business' => $businessEmail,
            'item_name' => $invoice->title,
            'amount' => $invoice->total_amount,
            'currency_code' => $currency,
            'return' => route('student.finance.index') . '?payment_success=1',
            'cancel_return' => route('student.finance.index') . '?payment_cancelled=1',
            'custom' => $invoice->id,
        ]);

        return 'https://www.paypal.com/cgi-bin/webscr?' . $params;
    }

    /**
     * Handle a successful payment.
     */
    public function handlePaymentSuccess(Invoice $invoice, string $method, float $amount, string $reference): void
    {
        $newPaid = $invoice->paid_amount + $amount;
        $status = $newPaid >= $invoice->total_amount ? 'paid' : 'partial';

        $invoice->update([
            'paid_amount' => $newPaid,
            'status' => $status,
            'payment_method' => $method,
            'paid_at' => now(),
        ]);
    }
}
