<?php

namespace App\Livewire\Exam;

use App\Models\AcademicSession;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Livewire\Component;

class MarkReport extends Component
{
    public ?int $academicSessionId = null;
    public ?int $examId = null;
    public ?int $schoolClassId = null;
    public ?int $sectionId = null;
    public ?int $subjectId = null;

    public function mount(): void
    {
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function render()
    {
        $sessions = AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get();
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        $sections = Section::query()->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))->orderBy('sort_order')->get();
        $subjects = Subject::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))
            ->orderBy('name')
            ->get();
        $exams = Exam::query()->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))->orderBy('name')->get();

        $query = Mark::query()
            ->with(['student', 'subject', 'exam'])
            ->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))
            ->when($this->examId, fn ($q) => $q->where('exam_id', $this->examId))
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->when($this->sectionId, fn ($q) => $q->where('section_id', $this->sectionId))
            ->when($this->subjectId, fn ($q) => $q->where('subject_id', $this->subjectId));

        if (auth()->user()?->hasRole('student')) {
            $query->where('student_id', auth()->id());
        }

        return view('livewire.exam.mark-report', [
            'sessions' => $sessions,
            'classes' => $classes,
            'sections' => $sections,
            'subjects' => $subjects,
            'exams' => $exams,
            'marks' => $query->latest()->get(),
        ]);
    }
}
