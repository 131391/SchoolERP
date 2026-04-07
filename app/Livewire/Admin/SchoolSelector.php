<?php

namespace App\Livewire\Admin;

use App\Models\School;
use Livewire\Component;

class SchoolSelector extends Component
{
    public $schools;
    public $selectedSchoolId;

    public function mount()
    {
        $this->schools = School::all();
        $this->selectedSchoolId = session('selected_school_id') ?? School::first()?->id;
    }

    public function updatedSelectedSchoolId($value)
    {
        session(['selected_school_id' => $value]);
        app()->instance('active_school_id', $value);
        
        $this->dispatch('school-changed');
        return redirect(request()->header('Referer'));
    }

    public function render()
    {
        return view('livewire.admin.school-selector');
    }
}
