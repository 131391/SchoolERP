<?php

namespace App\Livewire\Attendance;

use App\Models\AcademicSession;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentEnrolment;
use Livewire\Component;

class AttendanceGrid extends Component
{
    public ?int $academicSessionId = null;
    public ?int $schoolClassId = null;
    public ?int $sectionId = null;
    public string $date;
    public array $statusInputs = [];

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function updatedSchoolClassId(): void
    {
        $this->sectionId = null;
    }

    public function saveAttendance(): void
    {
        $this->validate([
            'academicSessionId' => ['required', 'exists:academic_sessions,id'],
            'schoolClassId' => ['required', 'exists:school_classes,id'],
            'sectionId' => ['required', 'exists:sections,id'],
            'date' => ['required', 'date'],
        ]);

        $enrolments = StudentEnrolment::query()
            ->where('academic_session_id', $this->academicSessionId)
            ->where('school_class_id', $this->schoolClassId)
            ->where('section_id', $this->sectionId)
            ->with('student')
            ->get();

        foreach ($enrolments as $enrolment) {
            $status = $this->statusInputs[$enrolment->student_id] ?? 'present';

            Attendance::updateOrCreate(
                [
                    'student_id' => $enrolment->student_id,
                    'date' => $this->date,
                    'academic_session_id' => $this->academicSessionId,
                ],
                [
                    'school_id' => $enrolment->school_id,
                    'school_class_id' => $this->schoolClassId,
                    'section_id' => $this->sectionId,
                    'status' => $status,
                ]
            );
        }

        session()->flash('status', 'Attendance saved successfully.');
    }

    public function render()
    {
        $sessions = AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get();
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        $sections = Section::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->orderBy('sort_order')
            ->get();

        $enrolments = collect();
        if ($this->academicSessionId && $this->schoolClassId && $this->sectionId) {
            $enrolments = StudentEnrolment::query()
                ->where('academic_session_id', $this->academicSessionId)
                ->where('school_class_id', $this->schoolClassId)
                ->where('section_id', $this->sectionId)
                ->with('student')
                ->get();

            $existing = Attendance::query()
                ->where('academic_session_id', $this->academicSessionId)
                ->where('school_class_id', $this->schoolClassId)
                ->where('section_id', $this->sectionId)
                ->whereDate('date', $this->date)
                ->pluck('status', 'student_id');

            foreach ($enrolments as $enrolment) {
                $this->statusInputs[$enrolment->student_id] = $this->statusInputs[$enrolment->student_id] ?? ($existing[$enrolment->student_id] ?? 'present');
            }
        }

        return view('livewire.attendance.attendance-grid', compact('sessions', 'classes', 'sections', 'enrolments'));
    }
}
