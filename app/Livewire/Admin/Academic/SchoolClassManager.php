<?php

namespace App\Livewire\Admin\Academic;

use App\Models\SchoolClass;
use Illuminate\Validation\Rule;
use Livewire\Component;

class SchoolClassManager extends Component
{
    public string $name = '';
    public int $sortOrder = 0;
    public ?int $editingId = null;
    public string $search = '';
    public string $sortBy = 'sort_order';
    public string $sortDirection = 'asc';
    public bool $showArchived = false;

    public function save(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('school_classes', 'name')
                    ->where(fn ($query) => $query->where('school_id', auth()->user()?->school_id)->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
            'sortOrder' => ['nullable', 'integer', 'min:0'],
        ], [
            'name.unique' => 'This class already exists for your school.',
        ]);

        if ($this->editingId) {
            SchoolClass::findOrFail($this->editingId)->update([
                'name' => $this->name,
                'sort_order' => $this->sortOrder,
            ]);
        } else {
            SchoolClass::create([
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
                'sort_order' => $this->sortOrder,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $class = SchoolClass::findOrFail($id);
        $this->editingId = $class->id;
        $this->name = $class->name;
        $this->sortOrder = (int) $class->sort_order;
    }

    public function delete(int $id): void
    {
        SchoolClass::findOrFail($id)->delete();
    }

    public function restore(int $id): void
    {
        SchoolClass::withTrashed()->findOrFail($id)->restore();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'sortOrder', 'editingId']);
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
        $classes = SchoolClass::query()
            ->when($this->showArchived, fn ($q) => $q->withTrashed())
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.school-class-manager', [
            'classes' => $classes,
        ]);
    }
}
