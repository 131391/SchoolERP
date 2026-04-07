<?php

namespace App\Livewire\Admin\Settings;

use App\Models\School;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SchoolSettingsManager extends Component
{
    public ?int $schoolId = null;

    // School Profile
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $title = '';

    public function mount()
    {
        $school = auth()->user()->school ?? School::find(auth()->user()->school_id);
        
        if ($school) {
            $this->schoolId = $school->id;
            $this->name = $school->name;
            $this->email = $school->email ?? '';
            $this->phone = $school->phone ?? '';
            $this->address = $school->address ?? '';
            $this->title = $school->title ?? '';
        }
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'title' => 'required|string|max:255',
        ];
    }

    public function save()
    {
        $this->validate();

        if ($this->schoolId) {
            School::where('id', $this->schoolId)->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'title' => $this->title,
            ]);

            session()->flash('success', 'School settings updated successfully.');
        }
    }

    public function render()
    {
        return view('livewire.admin.settings.school-settings-manager');
    }
}
