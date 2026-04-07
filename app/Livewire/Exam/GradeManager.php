<?php

namespace App\Livewire\Exam;

use App\Models\Grade;
use Illuminate\Validation\Rule;
use Livewire\Component;

class GradeManager extends Component
{
    public string $name = '';
    public float $gradePoint = 0;
    public float $markFrom = 0;
    public float $markUpto = 0;
    public ?string $comment = null;
    public ?int $editingId = null;

    public function save(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('grades', 'name')
                    ->where(fn ($q) => $q->where('school_id', auth()->user()?->school_id))
                    ->ignore($this->editingId),
            ],
            'gradePoint' => ['required', 'numeric', 'min:0', 'max:10'],
            'markFrom' => ['required', 'numeric', 'min:0', 'max:100'],
            'markUpto' => ['required', 'numeric', 'min:0', 'max:100', 'gte:markFrom'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        Grade::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
                'grade_point' => $this->gradePoint,
                'mark_from' => $this->markFrom,
                'mark_upto' => $this->markUpto,
                'comment' => $this->comment,
            ]
        );

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $grade = Grade::findOrFail($id);
        $this->editingId = $grade->id;
        $this->name = $grade->name;
        $this->gradePoint = (float) $grade->grade_point;
        $this->markFrom = (float) $grade->mark_from;
        $this->markUpto = (float) $grade->mark_upto;
        $this->comment = $grade->comment;
    }

    public function delete(int $id): void
    {
        Grade::findOrFail($id)->delete();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'gradePoint', 'markFrom', 'markUpto', 'comment', 'editingId']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.exam.grade-manager', [
            'grades' => Grade::query()->orderByDesc('mark_from')->get(),
        ]);
    }
}
