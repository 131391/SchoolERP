<?php

namespace App\Livewire\Attendance;

use App\Models\AcademicSession;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class AttendanceReport extends Component
{
    public ?int $academicSessionId = null;
    public ?int $schoolClassId = null;
    public ?int $sectionId = null;
    public string $month;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function updatedSchoolClassId(): void
    {
        $this->sectionId = null;
    }

    public function render()
    {
        $sessions = AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get();
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        $sections = Section::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->orderBy('sort_order')
            ->get();

        $start = Carbon::parse($this->month.'-01')->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $query = Attendance::query()
            ->with('student')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->when($this->academicSessionId, fn ($q) => $q->where('academic_session_id', $this->academicSessionId))
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->when($this->sectionId, fn ($q) => $q->where('section_id', $this->sectionId));

        if (auth()->user()?->hasRole('student')) {
            $query->where('student_id', auth()->id());
        }

        $attendanceRows = $query->get();

        $report = $attendanceRows
            ->groupBy('student_id')
            ->map(function (Collection $rows) {
                $first = $rows->first();
                return [
                    'student' => $first?->student?->name ?? 'Unknown',
                    'present' => $rows->where('status', 'present')->count(),
                    'absent' => $rows->where('status', 'absent')->count(),
                    'late' => $rows->where('status', 'late')->count(),
                ];
            })
            ->values();

        return view('livewire.attendance.attendance-report', compact('sessions', 'classes', 'sections', 'report'));
    }
}
