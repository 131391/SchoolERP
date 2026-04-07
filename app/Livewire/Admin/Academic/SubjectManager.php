<?php

namespace App\Livewire\Admin\Academic;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Validation\Rule;
use Livewire\Component;

class SubjectManager extends Component
{
    public ?int $schoolClassId = null;
    public ?int $academicSessionId = null;
    public string $name = '';
    public ?int $editingId = null;
    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';
    public bool $showArchived = false;

    public function save(): void
    {
        $this->validate([
            'schoolClassId' => ['required', 'exists:school_classes,id'],
            'academicSessionId' => ['required', 'exists:academic_sessions,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subjects', 'name')
                    ->where(fn ($query) => $query
                        ->where('school_class_id', $this->schoolClassId)
                        ->where('academic_session_id', $this->academicSessionId)
                        ->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
        ], [
            'name.unique' => 'This subject already exists for the selected class and session.',
        ]);

        if ($this->editingId) {
            Subject::findOrFail($this->editingId)->update([
                'school_class_id' => $this->schoolClassId,
                'academic_session_id' => $this->academicSessionId,
                'name' => $this->name,
            ]);
        } else {
            Subject::create([
                'school_id' => auth()->user()?->school_id,
                'school_class_id' => $this->schoolClassId,
                'academic_session_id' => $this->academicSessionId,
                'name' => $this->name,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $subject = Subject::findOrFail($id);
        $this->editingId = $subject->id;
        $this->schoolClassId = $subject->school_class_id;
        $this->academicSessionId = $subject->academic_session_id;
        $this->name = $subject->name;
    }

    public function delete(int $id): void
    {
        Subject::findOrFail($id)->delete();
    }

    public function restore(int $id): void
    {
        Subject::withTrashed()->findOrFail($id)->restore();
    }

    public function resetForm(): void
    {
        $this->reset(['schoolClassId', 'academicSessionId', 'name', 'editingId']);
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
        $subjects = Subject::query()
            ->when($this->showArchived, fn ($q) => $q->withTrashed())
            ->with(['schoolClass', 'academicSession'])
            ->when($this->search !== '', function ($q): void {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', '%'.$this->search.'%'))
                    ->orWhereHas('academicSession', fn ($sessionQuery) => $sessionQuery->where('name', 'like', '%'.$this->search.'%'));
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.subject-manager', [
            'subjects' => $subjects,
            'schoolClasses' => SchoolClass::query()->orderBy('sort_order')->get(),
            'academicSessions' => AcademicSession::query()->latest()->get(),
        ]);
    }
}
