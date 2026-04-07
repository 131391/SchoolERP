<?php

namespace App\Livewire\Admin\Frontend;

use App\Models\FrontendEvent;
use Livewire\Component;
use Livewire\WithPagination;

class EventManager extends Component
{
    use WithPagination;

    public string $search = '';
    
    // Form State
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $date = '';
    public string $time = '';
    public string $location = '';
    public string $description = '';
    public string $status = 'upcoming';

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:upcoming,completed,cancelled',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'title', 'date', 'time', 'location', 'description', 'status']);
        $this->status = 'upcoming';
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $event = FrontendEvent::findOrFail($id);
        $this->editingId = $event->id;
        $this->title = $event->title;
        $this->date = $event->date;
        $this->time = \Carbon\Carbon::parse($event->time)->format('H:i');
        $this->location = $event->location;
        $this->description = $event->description;
        $this->status = $event->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'date' => $this->date,
            'time' => $this->time,
            'location' => $this->location,
            'description' => $this->description,
            'status' => $this->status,
        ];

        if ($this->editingId) {
            FrontendEvent::where('id', $this->editingId)->update($data);
            session()->flash('success', 'Event updated successfully.');
        } else {
            FrontendEvent::create($data);
            session()->flash('success', 'Event created successfully.');
        }

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        FrontendEvent::findOrFail($id)->delete();
        session()->flash('success', 'Event deleted successfully.');
    }

    public function render()
    {
        $events = FrontendEvent::where('school_id', auth()->user()->school_id)
            ->where('title', 'like', "%{$this->search}%")
            ->orderBy('date', 'desc')
            ->paginate(12);

        return view('livewire.admin.frontend.event-manager', compact('events'));
    }
}
