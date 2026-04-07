<?php

namespace App\Livewire\Admin\Academic;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Syllabus;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class SyllabusManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public int $perPage = 10;
    public ?int $filterClassId = null;

    // Form state
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public ?int $school_class_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;
    public $file;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'school_class_id' => 'required|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'file' => $this->editingId ? 'nullable|file|max:10240' : 'required|file|max:10240',
        ];
    }

    public function updatedFilterClassId(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'title', 'school_class_id', 'section_id', 'subject_id', 'file']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $syllabus = Syllabus::findOrFail($id);
        $this->editingId = $syllabus->id;
        $this->title = $syllabus->title;
        $this->school_class_id = $syllabus->school_class_id;
        $this->section_id = $syllabus->section_id;
        $this->subject_id = $syllabus->subject_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;
        $sessionId = AcademicSession::where('school_id', $schoolId)
            ->where('is_active', true)->value('id');

        $data = [
            'title' => $this->title,
            'school_class_id' => $this->school_class_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'academic_session_id' => $sessionId,
            'school_id' => $schoolId,
        ];

        if ($this->file) {
            $data['file_path'] = $this->file->store('syllabi', 'public');
        }

        if ($this->editingId) {
            $syllabus = Syllabus::findOrFail($this->editingId);
            if ($this->file && $syllabus->file_path) {
                \Storage::disk('public')->delete($syllabus->file_path);
            }
            $syllabus->update($data);
            session()->flash('success', 'Syllabus updated.');
        } else {
            Syllabus::create($data);
            session()->flash('success', 'Syllabus created.');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'title', 'school_class_id', 'section_id', 'subject_id', 'file']);
    }

    public function delete(int $id): void
    {
        $syllabus = Syllabus::findOrFail($id);
        if ($syllabus->file_path) {
            \Storage::disk('public')->delete($syllabus->file_path);
        }
        $syllabus->delete();
        session()->flash('success', 'Syllabus deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;

        $syllabi = Syllabus::where('school_id', $schoolId)
            ->when($this->filterClassId, fn ($q) => $q->where('school_class_id', $this->filterClassId))
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->with(['schoolClass', 'section', 'subject'])
            ->latest()
            ->paginate($this->perPage);

        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->get();
        $sections = $this->school_class_id
            ? Section::where('school_class_id', $this->school_class_id)->orderBy('name')->get()
            : collect();
        $subjects = $this->school_class_id
            ? Subject::where('school_class_id', $this->school_class_id)->orderBy('name')->get()
            : collect();

        return view('livewire.admin.academic.syllabus-manager', compact('syllabi', 'classes', 'sections', 'subjects'));
    }
}
