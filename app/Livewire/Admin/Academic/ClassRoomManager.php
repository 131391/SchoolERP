<?php

namespace App\Livewire\Admin\Academic;

use App\Models\ClassRoom;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ClassRoomManager extends Component
{
    public string $name = '';
    public ?int $capacity = null;
    public ?int $editingId = null;
    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';
    public bool $showArchived = false;

    public function save(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('class_rooms', 'name')
                    ->where(fn ($query) => $query->where('school_id', auth()->user()?->school_id)->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ], [
            'name.unique' => 'This classroom already exists for your school.',
        ]);

        if ($this->editingId) {
            ClassRoom::findOrFail($this->editingId)->update([
                'name' => $this->name,
                'capacity' => $this->capacity,
            ]);
        } else {
            ClassRoom::create([
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
                'capacity' => $this->capacity,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $room = ClassRoom::findOrFail($id);
        $this->editingId = $room->id;
        $this->name = $room->name;
        $this->capacity = $room->capacity;
    }

    public function delete(int $id): void
    {
        ClassRoom::findOrFail($id)->delete();
    }

    public function restore(int $id): void
    {
        ClassRoom::withTrashed()->findOrFail($id)->restore();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'capacity', 'editingId']);
        $this->resetValidation();
    }

    public function sort(string $field): void
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
            return;
        }

        $this->sortBy = $field;
        $this->sortDirection = 'asc';
    }

    public function render()
    {
        $rooms = ClassRoom::query()
            ->when($this->showArchived, fn ($q) => $q->withTrashed())
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.class-room-manager', [
            'rooms' => $rooms,
        ]);
    }
}
