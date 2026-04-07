<?php

namespace App\Livewire\Admin\Student;

use App\Models\ParentProfile;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrolment;
use App\Models\AcademicSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class StudentTable extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public int $perPage = 15;
    public ?int $filterClassId = null;
    public ?int $filterSectionId = null;

    // Form state
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public ?int $class_id = null;
    public ?int $section_id = null;
    public string $phone = '';
    public string $address = '';
    public ?string $birthday = null;
    public string $gender = '';
    public string $blood_group = '';
    public string $parent_name = '';
    public string $parent_email = '';
    public $photo;

    protected function rules(): array
    {
        $userId = $this->editingId
            ? Student::find($this->editingId)?->user_id
            : null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => $this->editingId ? 'nullable|string|min:6' : 'required|string|min:6',
            'class_id' => 'required|exists:school_classes,id',
            'section_id' => 'required|exists:sections,id',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'birthday' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'blood_group' => 'nullable|string|max:10',
            'parent_name' => 'nullable|string|max:255',
            'parent_email' => 'nullable|email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function updatedFilterClassId(): void
    {
        $this->filterSectionId = null;
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset([
            'editingId', 'name', 'email', 'password', 'class_id', 'section_id',
            'phone', 'address', 'birthday', 'gender', 'blood_group',
            'parent_name', 'parent_email', 'photo',
        ]);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $student = Student::with('user', 'parentProfile.user')->findOrFail($id);
        $this->editingId = $student->id;
        $this->name = $student->user->name;
        $this->email = $student->user->email;
        $this->phone = $student->user->phone ?? '';
        $this->address = $student->user->address ?? '';
        $this->birthday = $student->user->birthday?->format('Y-m-d');
        $this->gender = $student->user->gender ?? '';
        $this->blood_group = $student->user->blood_group ?? '';

        // Get current enrolment
        $activeSession = AcademicSession::where('school_id', auth()->user()->school_id)
            ->where('is_active', true)->first();
        $enrolment = $student->enrolments()
            ->where('academic_session_id', $activeSession?->id)
            ->first();
        $this->class_id = $enrolment?->school_class_id;
        $this->section_id = $enrolment?->section_id;

        if ($student->parentProfile?->user) {
            $this->parent_name = $student->parentProfile->user->name;
            $this->parent_email = $student->parentProfile->user->email;
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;
        $sessionId = AcademicSession::where('school_id', $schoolId)
            ->where('is_active', true)->value('id');

        DB::transaction(function () use ($schoolId, $sessionId) {
            if ($this->editingId) {
                $student = Student::with('user')->findOrFail($this->editingId);
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'birthday' => $this->birthday ?: null,
                    'gender' => $this->gender ?: null,
                    'blood_group' => $this->blood_group ?: null,
                ];
                if ($this->password) {
                    $userData['password'] = Hash::make($this->password);
                }
                if ($this->photo) {
                    $userData['avatar'] = $this->photo->store('avatars', 'public');
                }
                $student->user->update($userData);

                // Update enrolment
                StudentEnrolment::updateOrCreate(
                    ['student_id' => $student->id, 'academic_session_id' => $sessionId],
                    [
                        'school_class_id' => $this->class_id,
                        'section_id' => $this->section_id,
                        'school_id' => $schoolId,
                    ]
                );

                session()->flash('success', 'Student updated.');
            } else {
                // Create user
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'school_id' => $schoolId,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'birthday' => $this->birthday ?: null,
                    'gender' => $this->gender ?: null,
                    'blood_group' => $this->blood_group ?: null,
                    'status' => true,
                ];
                if ($this->photo) {
                    $userData['avatar'] = $this->photo->store('avatars', 'public');
                }
                $user = User::create($userData);
                $user->assignRole('student');

                // Handle parent
                $parentProfileId = null;
                if ($this->parent_email) {
                    $parentUser = User::firstOrCreate(
                        ['email' => $this->parent_email],
                        [
                            'name' => $this->parent_name ?: 'Parent',
                            'password' => Hash::make(str()->random(8)),
                            'school_id' => $schoolId,
                            'status' => true,
                        ]
                    );
                    if (!$parentUser->hasRole('parent')) {
                        $parentUser->assignRole('parent');
                    }
                    $parentProfile = ParentProfile::firstOrCreate(
                        ['user_id' => $parentUser->id],
                        ['school_id' => $schoolId]
                    );
                    $parentProfileId = $parentProfile->id;
                }

                // Create student
                $student = Student::create([
                    'user_id' => $user->id,
                    'parent_profile_id' => $parentProfileId,
                    'school_id' => $schoolId,
                    'code' => $schoolId . '-' . $this->class_id . '-' . str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT),
                ]);

                // Create enrolment
                StudentEnrolment::create([
                    'student_id' => $student->id,
                    'school_class_id' => $this->class_id,
                    'section_id' => $this->section_id,
                    'academic_session_id' => $sessionId,
                    'school_id' => $schoolId,
                ]);

                session()->flash('success', 'Student created.');
            }
        });

        $this->showModal = false;
    }

    public function toggleStatus(int $id): void
    {
        $student = Student::with('user')->findOrFail($id);
        $student->user->update(['status' => !$student->user->status]);
    }

    public function delete(int $id): void
    {
        $student = Student::findOrFail($id);
        $student->user->delete();
        session()->flash('success', 'Student deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        $sessionId = AcademicSession::where('school_id', $schoolId)
            ->where('is_active', true)->value('id');

        $students = Student::where('students.school_id', $schoolId)
            ->join('users', 'students.user_id', '=', 'users.id')
            ->when($this->filterClassId || $this->filterSectionId, function ($q) use ($sessionId) {
                $q->whereHas('enrolments', function ($eq) use ($sessionId) {
                    $eq->where('academic_session_id', $sessionId)
                        ->when($this->filterClassId, fn ($r) => $r->where('school_class_id', $this->filterClassId))
                        ->when($this->filterSectionId, fn ($r) => $r->where('section_id', $this->filterSectionId));
                });
            })
            ->when($this->search, function ($q) {
                $q->where(function ($sq) {
                    $sq->where('users.name', 'like', "%{$this->search}%")
                        ->orWhere('users.email', 'like', "%{$this->search}%")
                        ->orWhere('students.code', 'like', "%{$this->search}%");
                });
            })
            ->select('students.*')
            ->with(['user', 'parentProfile.user', 'enrolments' => function ($q) use ($sessionId) {
                $q->where('academic_session_id', $sessionId)->with(['schoolClass', 'section']);
            }])
            ->orderBy('users.name')
            ->paginate($this->perPage);

        $classes = SchoolClass::where('school_id', $schoolId)->orderBy('name')->get();
        $filterSections = $this->filterClassId
            ? Section::where('school_class_id', $this->filterClassId)->orderBy('name')->get()
            : collect();
        $formSections = $this->class_id
            ? Section::where('school_class_id', $this->class_id)->orderBy('name')->get()
            : collect();

        return view('livewire.admin.student.student-table', compact('students', 'classes', 'filterSections', 'formSections'));
    }
}
