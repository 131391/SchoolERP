<?php

namespace App\Livewire\Finance;

use App\Models\AcademicSession;
use App\Models\Invoice;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentEnrolment;
use App\Models\User;
use Livewire\Component;

class InvoiceManager extends Component
{
    public ?int $studentId = null;
    public ?int $schoolClassId = null;
    public ?int $sectionId = null;
    public ?int $academicSessionId = null;
    public string $title = '';
    public float $totalAmount = 0;
    public ?string $dueDate = null;
    public string $search = '';
    public string $statusFilter = '';

    public function mount(): void
    {
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function createSingle(): void
    {
        $this->validate([
            'studentId' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'totalAmount' => ['required', 'numeric', 'min:0'],
            'dueDate' => ['nullable', 'date'],
        ]);

        Invoice::create([
            'school_id' => auth()->user()?->school_id,
            'student_id' => $this->studentId,
            'school_class_id' => $this->schoolClassId,
            'academic_session_id' => $this->academicSessionId,
            'title' => $this->title,
            'total_amount' => $this->totalAmount,
            'paid_amount' => 0,
            'status' => 'unpaid',
            'due_date' => $this->dueDate,
        ]);

        session()->flash('status', 'Invoice created successfully.');
        $this->reset(['studentId', 'title', 'totalAmount', 'dueDate']);
    }

    public function createMass(): void
    {
        $this->validate([
            'schoolClassId' => ['required', 'exists:school_classes,id'],
            'sectionId' => ['required', 'exists:sections,id'],
            'academicSessionId' => ['required', 'exists:academic_sessions,id'],
            'title' => ['required', 'string', 'max:255'],
            'totalAmount' => ['required', 'numeric', 'min:0'],
            'dueDate' => ['nullable', 'date'],
        ]);

        $enrolments = StudentEnrolment::query()
            ->where('school_class_id', $this->schoolClassId)
            ->where('section_id', $this->sectionId)
            ->where('academic_session_id', $this->academicSessionId)
            ->get();

        foreach ($enrolments as $enrolment) {
            Invoice::create([
                'school_id' => $enrolment->school_id,
                'student_id' => $enrolment->student_id,
                'school_class_id' => $this->schoolClassId,
                'academic_session_id' => $this->academicSessionId,
                'title' => $this->title,
                'total_amount' => $this->totalAmount,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'due_date' => $this->dueDate,
            ]);
        }

        session()->flash('status', 'Mass invoice generation completed.');
    }

    public function delete(int $id): void
    {
        Invoice::findOrFail($id)->delete();
    }

    public function render()
    {
        $students = User::query()->role('student')->orderBy('name')->get();
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        $sections = Section::query()
            ->when($this->schoolClassId, fn ($q) => $q->where('school_class_id', $this->schoolClassId))
            ->orderBy('sort_order')
            ->get();
        $sessions = AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get();

        return view('livewire.finance.invoice-manager', [
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'sessions' => $sessions,
            'invoices' => Invoice::query()
                ->with('student')
                ->when($this->search !== '', fn ($q) => $q->where('title', 'like', '%'.$this->search.'%'))
                ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
                ->latest()
                ->get(),
        ]);
    }
}
