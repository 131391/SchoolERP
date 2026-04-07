<?php

namespace App\Livewire\Admin\User;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class TeacherManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public int $perPage = 15;
    
    // Form State
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $phone = '';
    public string $address = '';
    public string $gender = '';
    public string $blood_group = '';
    public ?int $department_id = null;
    public string $designation = '';
    public string $about = '';
    public bool $show_on_website = false;
    public $photo;

    protected function rules(): array
    {
        $userId = $this->editingId ? Teacher::find($this->editingId)?->user_id : null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => $this->editingId ? 'nullable|string|min:6' : 'required|string|min:6',
            'department_id' => 'required|exists:departments,id',
            'designation' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset([
            'editingId', 'name', 'email', 'password', 'phone', 'address', 
            'gender', 'blood_group', 'department_id', 'designation', 
            'about', 'show_on_website', 'photo'
        ]);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        $this->editingId = $teacher->id;
        $this->name = $teacher->user->name;
        $this->email = $teacher->user->email;
        $this->phone = $teacher->user->phone ?? '';
        $this->address = $teacher->user->address ?? '';
        $this->gender = $teacher->user->gender ?? '';
        $this->blood_group = $teacher->user->blood_group ?? '';
        $this->department_id = $teacher->department_id;
        $this->designation = $teacher->designation ?? '';
        $this->about = $teacher->about ?? '';
        $this->show_on_website = $teacher->show_on_website;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        DB::transaction(function () use ($schoolId) {
            if ($this->editingId) {
                $teacher = Teacher::with('user')->findOrFail($this->editingId);
                
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'gender' => $this->gender ?: null,
                    'blood_group' => $this->blood_group ?: null,
                ];
                if ($this->password) $userData['password'] = Hash::make($this->password);
                if ($this->photo) $userData['avatar'] = $this->photo->store('avatars', 'public');
                
                $teacher->user->update($userData);
                
                $teacher->update([
                    'department_id' => $this->department_id,
                    'designation' => $this->designation,
                    'about' => $this->about,
                    'show_on_website' => $this->show_on_website,
                ]);

                session()->flash('success', 'Teacher updated.');
            } else {
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'school_id' => $schoolId,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'gender' => $this->gender ?: null,
                    'blood_group' => $this->blood_group ?: null,
                    'status' => true,
                ];
                if ($this->photo) $userData['avatar'] = $this->photo->store('avatars', 'public');
                
                $user = User::create($userData);
                $user->assignRole(UserRole::Teacher->value);

                Teacher::create([
                    'user_id' => $user->id,
                    'school_id' => $schoolId,
                    'department_id' => $this->department_id,
                    'designation' => $this->designation,
                    'about' => $this->about,
                    'show_on_website' => $this->show_on_website,
                ]);

                session()->flash('success', 'Teacher created.');
            }
        });

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->user->delete();
        session()->flash('success', 'Teacher deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        
        $teachers = Teacher::where('school_id', $schoolId)
            ->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->with(['user', 'department'])
            ->latest()
            ->paginate($this->perPage);
            
        $departments = Department::where('school_id', $schoolId)->orderBy('name')->get();

        return view('livewire.admin.user.teacher-manager', compact('teachers', 'departments'));
    }
}
