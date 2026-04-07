<?php

namespace App\Livewire\Admin\Academic;

use App\Models\Department;
use Illuminate\Validation\Rule;
use Livewire\Component;

class DepartmentManager extends Component
{
    public string $name = '';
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
                Rule::unique('departments', 'name')
                    ->where(fn ($query) => $query->where('school_id', auth()->user()?->school_id)->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
        ], [
            'name.unique' => 'This department already exists for your school.',
        ]);

        if ($this->editingId) {
            Department::findOrFail($this->editingId)->update(['name' => $this->name]);
        } else {
            Department::create([
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $department = Department::findOrFail($id);
        $this->editingId = $department->id;
        $this->name = $department->name;
    }

    public function delete(int $id): void
    {
        Department::findOrFail($id)->delete();
    }

    public function restore(int $id): void
    {
        Department::withTrashed()->findOrFail($id)->restore();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'editingId']);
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
        $departments = Department::query()
            ->when($this->showArchived, fn ($q) => $q->withTrashed())
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.department-manager', [
            'departments' => $departments,
        ]);
    }
}
