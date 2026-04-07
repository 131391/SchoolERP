<?php

namespace App\Livewire\Admin\Academic;

use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Validation\Rule;
use Livewire\Component;

class SectionManager extends Component
{
    public ?int $schoolClassId = null;
    public string $name = '';
    public int $sortOrder = 0;
    public ?int $editingId = null;
    public string $search = '';
    public string $sortBy = 'sort_order';
    public string $sortDirection = 'asc';

    public function save(): void
    {
        $this->validate([
            'schoolClassId' => ['required', 'exists:school_classes,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sections', 'name')
                    ->where(fn ($query) => $query->where('school_class_id', $this->schoolClassId))
                    ->ignore($this->editingId),
            ],
            'sortOrder' => ['nullable', 'integer', 'min:0'],
        ], [
            'name.unique' => 'This section already exists for the selected class.',
        ]);

        if ($this->editingId) {
            Section::findOrFail($this->editingId)->update([
                'school_class_id' => $this->schoolClassId,
                'name' => $this->name,
                'sort_order' => $this->sortOrder,
            ]);
        } else {
            Section::create([
                'school_id' => auth()->user()?->school_id,
                'school_class_id' => $this->schoolClassId,
                'name' => $this->name,
                'sort_order' => $this->sortOrder,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $section = Section::findOrFail($id);
        $this->editingId = $section->id;
        $this->schoolClassId = (int) $section->school_class_id;
        $this->name = $section->name;
        $this->sortOrder = (int) $section->sort_order;
    }

    public function delete(int $id): void
    {
        Section::findOrFail($id)->delete();
    }

    public function resetForm(): void
    {
        $this->reset(['schoolClassId', 'name', 'sortOrder', 'editingId']);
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
        $sections = Section::query()
            ->with('schoolClass')
            ->when($this->search !== '', function ($q): void {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', '%'.$this->search.'%'));
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.section-manager', [
            'schoolClasses' => SchoolClass::query()->orderBy('sort_order')->get(),
            'sections' => $sections,
        ]);
    }
}
