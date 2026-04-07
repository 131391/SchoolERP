<?php

namespace App\Livewire\Admin\Academic;

use App\Models\AcademicSession;
use Illuminate\Validation\Rule;
use Livewire\Component;

class AcademicSessionManager extends Component
{
    public string $name = '';
    public bool $isActive = false;
    public ?int $editingId = null;
    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    public function save(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('academic_sessions', 'name')
                    ->where(fn ($query) => $query->where('school_id', get_school_id()))
                    ->ignore($this->editingId),
            ],
            'isActive' => ['boolean'],
        ], [
            'name.unique' => 'This session already exists for your school.',
        ]);

        if ($this->editingId) {
            $session = AcademicSession::findOrFail($this->editingId);
            $session->update([
                'name' => $this->name,
                'is_active' => $this->isActive,
            ]);
        } else {
            AcademicSession::create([
                'name' => $this->name,
                'is_active' => $this->isActive,
            ]);
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $session = AcademicSession::findOrFail($id);
        $this->editingId = $session->id;
        $this->name = $session->name;
        $this->isActive = (bool) $session->is_active;
    }

    public function delete(int $id): void
    {
        AcademicSession::findOrFail($id)->delete();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'isActive', 'editingId']);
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
        $sessions = AcademicSession::query()
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.academic.academic-session-manager', [
            'sessions' => $sessions,
        ]);
    }
}
