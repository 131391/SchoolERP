<?php

namespace App\Livewire\Admin\Transport;

use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class TripManager extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 15;
    
    // Form State
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $route_fare = '';
    public ?int $vehicle_id = null;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'route_fare' => 'required|numeric|min:0',
            'vehicle_id' => 'required|exists:vehicles,id',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'title', 'route_fare', 'vehicle_id']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $trip = Trip::findOrFail($id);
        $this->editingId = $trip->id;
        $this->title = $trip->title;
        $this->route_fare = $trip->route_fare;
        $this->vehicle_id = $trip->vehicle_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'route_fare' => $this->route_fare,
            'vehicle_id' => $this->vehicle_id,
        ];

        if ($this->editingId) {
            Trip::where('id', $this->editingId)->update($data);
            session()->flash('success', 'Trip updated successfully.');
        } else {
            Trip::create($data);
            session()->flash('success', 'Trip created successfully.');
        }

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        Trip::findOrFail($id)->delete();
        session()->flash('success', 'Trip deleted successfully.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        
        $trips = Trip::where('school_id', $schoolId)
            ->where('title', 'like', "%{$this->search}%")
            ->with(['vehicle.driver.user'])
            ->latest()
            ->paginate($this->perPage);
            
        $vehicles = Vehicle::where('school_id', $schoolId)->where('status', 'active')->get();

        return view('livewire.admin.transport.trip-manager', compact('trips', 'vehicles'));
    }
}
