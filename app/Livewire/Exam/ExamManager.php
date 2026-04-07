<?php

namespace App\Livewire\Exam;

use App\Models\AcademicSession;
use App\Models\Exam;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ExamManager extends Component
{
    public ?int $academicSessionId = null;
    public string $name = '';
    public ?string $startDate = null;
    public ?string $endDate = null;
    public ?int $editingId = null;
    public string $search = '';

    public function mount(): void
    {
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function save(): void
    {
        $this->validate([
            'academicSessionId' => ['required', 'exists:academic_sessions,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('exams', 'name')
                    ->where(fn ($q) => $q->where('academic_session_id', $this->academicSessionId)->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
            'startDate' => ['nullable', 'date'],
            'endDate' => ['nullable', 'date', 'after_or_equal:startDate'],
        ]);

        Exam::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'academic_session_id' => $this->academicSessionId,
                'name' => $this->name,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ]
        );

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $exam = Exam::findOrFail($id);
        $this->editingId = $exam->id;
        $this->academicSessionId = $exam->academic_session_id;
        $this->name = $exam->name;
        $this->startDate = optional($exam->start_date)->format('Y-m-d');
        $this->endDate = optional($exam->end_date)->format('Y-m-d');
    }

    public function delete(int $id): void
    {
        Exam::findOrFail($id)->delete();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'startDate', 'endDate', 'editingId']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.exam.exam-manager', [
            'sessions' => AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get(),
            'exams' => Exam::query()
                ->with('academicSession')
                ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
                ->latest()
                ->get(),
        ]);
    }
}
