<?php

namespace App\Livewire\Admin\Academic;

use App\Models\AcademicSession;
use App\Models\ClassRoom;
use App\Models\Routine;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Livewire\Component;

class RoutineGrid extends Component
{
    public ?int $filterClassId = null;
    public ?int $filterSectionId = null;

    // Form state
    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $school_class_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;
    public ?int $teacher_id = null;
    public ?int $class_room_id = null;
    public string $day = 'monday';
    public string $start_time = '';
    public string $end_time = '';

    protected array $rules = [
        'school_class_id' => 'required|exists:school_classes,id',
        'section_id' => 'required|exists:sections,id',
        'subject_id' => 'required|exists:subjects,id',
        'teacher_id' => 'nullable|exists:teachers,id',
        'class_room_id' => 'nullable|exists:class_rooms,id',
        'day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
        'start_time' => 'required',
        'end_time' => 'required',
    ];

    public function updatedFilterClassId(): void
    {
        $this->filterSectionId = null;
    }

    public function openCreate(string $day = 'monday'): void
    {
        $this->reset(['editingId', 'subject_id', 'teacher_id', 'class_room_id', 'start_time', 'end_time']);
        $this->day = $day;
        $this->school_class_id = $this->filterClassId;
        $this->section_id = $this->filterSectionId;
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $routine = Routine::findOrFail($id);
        $this->editingId = $routine->id;
        $this->school_class_id = $routine->school_class_id;
        $this->section_id = $routine->section_id;
        $this->subject_id = $routine->subject_id;
        $this->teacher_id = $routine->teacher_id;
        $this->class_room_id = $routine->class_room_id;
        $this->day = $routine->day;
        $this->start_time = $routine->start_time?->format('H:i') ?? '';
        $this->end_time = $routine->end_time?->format('H:i') ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;
        $sessionId = AcademicSession::where('school_id', $schoolId)
            ->where('is_active', true)->value('id');

        $data = [
            'school_class_id' => $this->school_class_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'teacher_id' => $this->teacher_id,
            'class_room_id' => $this->class_room_id,
            'academic_session_id' => $sessionId,
            'school_id' => $schoolId,
            'day' => $this->day,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ];

        if ($this->editingId) {
            Routine::findOrFail($this->editingId)->update($data);
            session()->flash('success', 'Routine updated.');
        } else {
            Routine::create($data);
            session()->flash('success', 'Routine created.');
        }

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        Routine::findOrFail($id)->delete();
        session()->flash('success', 'Routine deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        $routines = collect();
        if ($this->filterClassId && $this->filterSectionId) {
            $routines = Routine::where('school_id', $schoolId)
                ->where('school_class_id', $this->filterClassId)
                ->where('section_id', $this->filterSectionId)
                ->with(['subject', 'teacher.user', 'classRoom'])
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');
        }

        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->get();
        $sections = $this->filterClassId
            ? Section::where('school_class_id', $this->filterClassId)->orderBy('name')->get()
            : collect();
        $subjects = $this->school_class_id
            ? Subject::where('school_class_id', $this->school_class_id)->orderBy('name')->get()
            : collect();
        $teachers = Teacher::where('school_id', $schoolId)->with('user')->get();
        $classRooms = ClassRoom::where('school_id', $schoolId)->orderBy('name')->get();

        return view('livewire.admin.academic.routine-grid', compact(
            'routines', 'days', 'classes', 'sections', 'subjects', 'teachers', 'classRooms'
        ));
    }
}
