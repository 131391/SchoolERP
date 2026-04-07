<?php

namespace App\Livewire\Admin\Student;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrolment;
use Livewire\Component;

class PromotionWizard extends Component
{
    public ?int $sessionFromId = null;
    public ?int $sessionToId = null;
    public ?int $classFromId = null;
    public ?int $classToId = null;

    public array $selectedStudents = [];
    public array $sectionMapping = [];
    public bool $showResults = false;
    public int $promotedCount = 0;

    public function loadStudents(): void
    {
        $this->selectedStudents = [];
        $this->sectionMapping = [];
    }

    public function promote(): void
    {
        $this->validate([
            'sessionFromId' => 'required|exists:academic_sessions,id',
            'sessionToId' => 'required|exists:academic_sessions,id|different:sessionFromId',
            'classFromId' => 'required|exists:school_classes,id',
            'classToId' => 'required|exists:school_classes,id',
        ]);

        $schoolId = auth()->user()->school_id;

        $students = Student::whereHas('enrolments', function ($q) {
            $q->where('school_class_id', $this->classFromId)
              ->where('academic_session_id', $this->sessionFromId);
        })->where('school_id', $schoolId)->get();

        $count = 0;
        foreach ($students as $student) {
            if (!in_array($student->id, $this->selectedStudents)) {
                continue;
            }

            $sectionId = $this->sectionMapping[$student->id] ?? null;
            if (!$sectionId) {
                continue;
            }

            // Check if already enrolled in target
            $exists = StudentEnrolment::where('student_id', $student->id)
                ->where('school_class_id', $this->classToId)
                ->where('academic_session_id', $this->sessionToId)
                ->exists();

            if (!$exists) {
                StudentEnrolment::create([
                    'student_id' => $student->id,
                    'school_class_id' => $this->classToId,
                    'section_id' => $sectionId,
                    'academic_session_id' => $this->sessionToId,
                    'school_id' => $schoolId,
                ]);
                $count++;
            }
        }

        $this->promotedCount = $count;
        $this->showResults = true;
        session()->flash('success', "{$count} students promoted successfully.");
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        $sessions = AcademicSession::where('school_id', $schoolId)->orderByDesc('is_active')->get();
        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->get();

        $students = collect();
        if ($this->classFromId && $this->sessionFromId) {
            $students = Student::whereHas('enrolments', function ($q) {
                $q->where('school_class_id', $this->classFromId)
                  ->where('academic_session_id', $this->sessionFromId);
            })->where('school_id', $schoolId)->with('user')->get();
        }

        $targetSections = $this->classToId
            ? Section::where('school_class_id', $this->classToId)->orderBy('name')->get()
            : collect();

        return view('livewire.admin.student.promotion-wizard', compact('sessions', 'classes', 'students', 'targetSections'));
    }
}
