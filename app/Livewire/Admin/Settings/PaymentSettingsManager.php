<?php

namespace App\Livewire\Admin\Settings;

use App\Models\PaymentSetting;
use App\Models\SystemSetting;
use Livewire\Component;

class PaymentSettingsManager extends Component
{
    // System Wide Currency (This should ideally be in system_settings but putting here for context)
    public string $globalCurrency = 'USD';
    public string $globalCurrencyPosition = 'left';

    // Stripe
    public bool $stripeEnabled = false;
    public string $stripeCurrency = 'USD';
    public string $stripePublicKey = '';
    public string $stripeSecretKey = '';

    // PayPal
    public bool $paypalEnabled = false;
    public string $paypalCurrency = 'USD';
    public string $paypalClientId = '';
    public string $paypalBusinessEmail = '';

    public function mount()
    {
        $schoolId = auth()->user()->school_id;

        // Load Global currency preference (dummy fallback for now if not set)
        $systemSettings = SystemSetting::where('school_id', $schoolId)->where('group', 'currency')->get()->keyBy('key');
        $this->globalCurrency = $systemSettings->get('currency')?->value ?? 'USD';
        $this->globalCurrencyPosition = $systemSettings->get('position')?->value ?? 'left';

        // Load Stripe
        $stripe = PaymentSetting::where('school_id', $schoolId)->where('gateway', 'stripe')->get()->keyBy('key');
        $this->stripeEnabled = (bool) ($stripe->get('enabled')?->value ?? false);
        $this->stripeCurrency = $stripe->get('currency')?->value ?? 'USD';
        $this->stripePublicKey = $stripe->get('public_key')?->value ?? '';
        $this->stripeSecretKey = $stripe->get('secret_key')?->value ?? '';

        // Load PayPal
        $paypal = PaymentSetting::where('school_id', $schoolId)->where('gateway', 'paypal')->get()->keyBy('key');
        $this->paypalEnabled = (bool) ($paypal->get('enabled')?->value ?? false);
        $this->paypalCurrency = $paypal->get('currency')?->value ?? 'USD';
        $this->paypalClientId = $paypal->get('client_id')?->value ?? '';
        $this->paypalBusinessEmail = $paypal->get('business_email')?->value ?? '';
    }

    protected function rules()
    {
        return [
            'stripePublicKey' => 'nullable|string',
            'stripeSecretKey' => 'nullable|string',
            'paypalClientId' => 'nullable|string',
            'paypalBusinessEmail' => 'nullable|email',
        ];
    }

    public function saveSystemCurrency()
    {
        $schoolId = auth()->user()->school_id;
        SystemSetting::updateOrCreate(['school_id' => $schoolId, 'group' => 'currency', 'key' => 'currency'], ['value' => $this->globalCurrency]);
        SystemSetting::updateOrCreate(['school_id' => $schoolId, 'group' => 'currency', 'key' => 'position'], ['value' => $this->globalCurrencyPosition]);
        session()->flash('success_currency', 'System currency preferences updated.');
    }

    public function saveStripe()
    {
        $this->validate(['stripePublicKey' => 'nullable|string', 'stripeSecretKey' => 'nullable|string']);
        $schoolId = auth()->user()->school_id;

        $settings = [
            'enabled' => $this->stripeEnabled ? '1' : '0',
            'currency' => $this->stripeCurrency,
            'public_key' => $this->stripePublicKey,
        ];
        
        // Preserve secret if empty
        if (!empty($this->stripeSecretKey)) {
            $settings['secret_key'] = $this->stripeSecretKey;
        }

        foreach ($settings as $key => $val) {
            PaymentSetting::updateOrCreate(
                ['school_id' => $schoolId, 'gateway' => 'stripe', 'key' => $key],
                ['value' => $val]
            );
        }

        session()->flash('success_stripe', 'Stripe settings updated successfully.');
    }

    public function savePaypal()
    {
        $this->validate(['paypalClientId' => 'nullable|string', 'paypalBusinessEmail' => 'nullable|email']);
        $schoolId = auth()->user()->school_id;

        $settings = [
            'enabled' => $this->paypalEnabled ? '1' : '0',
            'currency' => $this->paypalCurrency,
            'client_id' => $this->paypalClientId,
            'business_email' => $this->paypalBusinessEmail,
        ];

        foreach ($settings as $key => $val) {
            PaymentSetting::updateOrCreate(
                ['school_id' => $schoolId, 'gateway' => 'paypal', 'key' => $key],
                ['value' => $val]
            );
        }

        session()->flash('success_paypal', 'PayPal settings updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.settings.payment-settings-manager');
    }
}
