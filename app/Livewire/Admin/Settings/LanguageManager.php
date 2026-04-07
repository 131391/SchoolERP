<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use Illuminate\Support\Facades\File;

class LanguageManager extends Component
{
    public $languages = [];
    public $currentLang = 'en';
    public $translations = [];
    public $newLanguageCode = '';

    public function mount()
    {
        $this->loadLanguages();
        $this->loadTranslations();
    }

    public function loadLanguages()
    {
        $files = File::files(base_path('lang'));
        $this->languages = [];
        
        foreach ($files as $file) {
            if ($file->getExtension() === 'json') {
                $this->languages[] = [
                    'code' => current(explode('.', $file->getFilename())),
                    'path' => $file->getPathname()
                ];
            }
        }
    }

    public function loadTranslations()
    {
        $path = base_path("lang/{$this->currentLang}.json");
        if (File::exists($path)) {
            $this->translations = json_decode(File::get($path), true) ?? [];
        } else {
            $this->translations = [];
        }
    }

    public function switchLanguage($code)
    {
        $this->currentLang = $code;
        $this->loadTranslations();
    }

    public function createLanguage()
    {
        $this->validate(['newLanguageCode' => 'required|string|min:2|max:5']);
        $code = strtolower(trim($this->newLanguageCode));
        $path = base_path("lang/{$code}.json");

        if (!File::exists($path)) {
            // Copy english keys over as default
            $enPath = base_path('lang/en.json');
            $data = File::exists($enPath) ? File::get($enPath) : '{}';
            File::put($path, $data);
            
            $this->loadLanguages();
            $this->switchLanguage($code);
            $this->newLanguageCode = '';
            session()->flash('success', "Language {$code} created successfully!");
        } else {
            session()->flash('error', 'Language already exists.');
        }
    }

    public function saveTranslations()
    {
        $path = base_path("lang/{$this->currentLang}.json");
        File::put($path, json_encode($this->translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        session()->flash('success', 'Translations saved successfully.');
    }

    public function render()
    {
        return view('livewire.admin.settings.language-manager');
    }
}
