<?php

namespace App\Livewire\Communication;

use App\Models\CalendarEvent;
use Livewire\Component;

class CalendarEventManager extends Component
{
    public string $title = '';
    public ?string $description = null;
    public string $startDate;
    public string $endDate;
    public ?int $editingId = null;

    public function mount(): void
    {
        $this->startDate = now()->format('Y-m-d\TH:i');
        $this->endDate = now()->addHour()->format('Y-m-d\TH:i');
    }

    public function save(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
        ]);

        CalendarEvent::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'title' => $this->title,
                'description' => $this->description,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ]
        );

        $this->reset(['title', 'description', 'editingId']);
        $this->resetValidation();
    }

    public function edit(int $id): void
    {
        $event = CalendarEvent::findOrFail($id);
        $this->editingId = $event->id;
        $this->title = $event->title;
        $this->description = $event->description;
        $this->startDate = optional($event->start_date)->format('Y-m-d\TH:i');
        $this->endDate = optional($event->end_date)->format('Y-m-d\TH:i');
    }

    public function delete(int $id): void
    {
        CalendarEvent::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.communication.calendar-event-manager', [
            'events' => CalendarEvent::query()->orderByDesc('start_date')->get(),
        ]);
    }
}
