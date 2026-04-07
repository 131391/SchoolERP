<?php

namespace App\Livewire\Admin\Transport;

use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class VehicleManager extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 15;
    
    // Form State
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $registration_number = '';
    public string $model = '';
    public string $capacity = '';
    public string $year_made = '';
    public ?int $driver_id = null;
    public string $status = 'active'; // active, maintenance, retired

    protected function rules(): array
    {
        return [
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number,' . $this->editingId,
            'model' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'year_made' => 'nullable|integer',
            'driver_id' => 'nullable|exists:drivers,id',
            'status' => 'required|in:active,maintenance,retired',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'registration_number', 'model', 'capacity', 'year_made', 'driver_id', 'status']);
        $this->status = 'active';
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $vehicle = Vehicle::findOrFail($id);
        $this->editingId = $vehicle->id;
        $this->registration_number = $vehicle->registration_number;
        $this->model = $vehicle->model ?? '';
        $this->capacity = $vehicle->capacity ?? '';
        $this->year_made = $vehicle->year_made ?? '';
        $this->driver_id = $vehicle->driver_id;
        $this->status = $vehicle->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'registration_number' => $this->registration_number,
            'model' => $this->model,
            'capacity' => $this->capacity ?: null,
            'year_made' => $this->year_made ?: null,
            'driver_id' => $this->driver_id ?: null,
            'status' => $this->status,
        ];

        if ($this->editingId) {
            Vehicle::where('id', $this->editingId)->update($data);
            session()->flash('success', 'Vehicle updated successfully.');
        } else {
            Vehicle::create($data);
            session()->flash('success', 'Vehicle created successfully.');
        }

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        Vehicle::findOrFail($id)->delete();
        session()->flash('success', 'Vehicle deleted successfully.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        
        $vehicles = Vehicle::where('school_id', $schoolId)
            ->where(function ($q) {
                $q->where('registration_number', 'like', "%{$this->search}%")
                  ->orWhere('model', 'like', "%{$this->search}%");
            })
            ->with('driver.user')
            ->latest()
            ->paginate($this->perPage);
            
        $drivers = Driver::where('school_id', $schoolId)->with('user')->get();

        return view('livewire.admin.transport.vehicle-manager', compact('vehicles', 'drivers'));
    }
}
