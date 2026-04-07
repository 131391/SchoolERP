<?php

namespace App\Livewire\Admin\Settings;

use App\Models\SmtpSetting;
use Livewire\Component;

class SmtpSettingsManager extends Component
{
    public string $protocol = '';
    public string $host = '';
    public string $port = '';
    public string $username = '';
    public string $password = '';

    public function mount()
    {
        $schoolId = auth()->user()->school_id;
        $settings = SmtpSetting::where('school_id', $schoolId)->get()->keyBy('key');

        $this->protocol = $settings->get('protocol')?->value ?? 'smtp';
        $this->host = $settings->get('host')?->value ?? '';
        $this->port = $settings->get('port')?->value ?? '';
        $this->username = $settings->get('username')?->value ?? '';
        
        // Only load if exists, password typically isn't sent back to front end but keeping since admin panel
        $this->password = $settings->get('password')?->value ?? ''; 
    }

    protected function rules()
    {
        return [
            'protocol' => 'required|string',
            'host' => 'required|string',
            'port' => 'required|string',
            'username' => 'required|string',
            'password' => 'nullable|string',
        ];
    }

    public function save()
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $keys = ['protocol', 'host', 'port', 'username', 'password'];
        
        foreach ($keys as $key) {
            // If password is empty we don't update it to preserve the existing password
            if ($key === 'password' && empty($this->password)) {
                continue;
            }

            SmtpSetting::updateOrCreate(
                ['school_id' => $schoolId, 'key' => $key],
                ['value' => $this->$key]
            );
        }

        session()->flash('success', 'SMTP Configuration saved successfully.');
    }

    public function render()
    {
        return view('livewire.admin.settings.smtp-settings-manager');
    }
}
