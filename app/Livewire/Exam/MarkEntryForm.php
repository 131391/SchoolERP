<?php

namespace App\Livewire\Exam;

use App\Models\AcademicSession;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentEnrolment;
use App\Models\Subject;
use App\Services\GradeService;
use Livewire\Component;

class MarkEntryForm extends Component
{
    public ?int $academicSessionId = null;
    public ?int $schoolClassId = null;
    public ?int $sectionId = null;
    public ?int $subjectId = null;
    public ?int $examId = null;
    public array $markInputs = [];

    public function mount(): void
    {
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function updatedSchoolClassId(): void
    {
        $this->sectionId = null;
        $this->subjectId = null;
    }

    public function saveMarks(): void
    {
        $this->validate([
            'academicSessionId' => ['required', 'exists:academic_sessions,id'],
            'schoolClassId' => ['required', 'exists:school_classes,id'],
            'sectionId' => ['required', 'exists:sections,id'],
            'subjectId' => ['required', 'exists:subjects,id'],
            'examId' => ['required', 'exists:exams,id'],
        ]);

        $enrolments = StudentEnrolment::query()
            ->where('academic_session_id', $this->academicSessionId)
            ->where('school_class_id', $this->schoolClassId)
            ->where('section_id', $this->sectionId)
            ->get();

        foreach ($enrolments as $enrolment) {
            $value = (float) ($this->markInputs[$enrolment->student_id] ?? 0);
            Mark::updateOrCreate(
                [
                    'student_id' => $enrolment->student_id,
                    'subject_id' => $this->subjectId,
                    'exam_id' => $this->examId,
                ],
                [
                    'school_id' => $enrolment->school_id,
                    'school_class_id' => $this->schoolClassId,
                    'section_id' => $this->sectionId,
                    'academic_session_id' => $this->academicSessionId,
                    'mark_obtained' => $value,
                ]
            );
        }

        session()->flash('status', 'Marks saved successfully.');
    }

    public function render(GradeService $gradeService)
    {
        $sessions = AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get();
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        $sections = Section::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->orderBy('sort_order')
            ->get();
        $subjects = Subject::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))
            ->orderBy('name')
            ->get();
        $exams = Exam::query()
            ->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))
            ->orderBy('name')
            ->get();

        $enrolments = collect();
        $gradePreview = [];
        if ($this->academicSessionId && $this->schoolClassId && $this->sectionId && $this->subjectId && $this->examId) {
            $enrolments = StudentEnrolment::query()
                ->with('student')
                ->where('academic_session_id', $this->academicSessionId)
                ->where('school_class_id', $this->schoolClassId)
                ->where('section_id', $this->sectionId)
                ->get();

            $existing = Mark::query()
                ->where('academic_session_id', $this->academicSessionId)
                ->where('school_class_id', $this->schoolClassId)
                ->where('section_id', $this->sectionId)
                ->where('subject_id', $this->subjectId)
                ->where('exam_id', $this->examId)
                ->pluck('mark_obtained', 'student_id');

            foreach ($enrolments as $enrolment) {
                $value = (float) ($this->markInputs[$enrolment->student_id] ?? ($existing[$enrolment->student_id] ?? 0));
                $this->markInputs[$enrolment->student_id] = $value;
                $gradePreview[$enrolment->student_id] = $gradeService->resolveGrade($value)?->name ?? '-';
            }
        }

        return view('livewire.exam.mark-entry-form', compact(
            'sessions',
            'classes',
            'sections',
            'subjects',
            'exams',
            'enrolments',
            'gradePreview'
        ));
    }
}
