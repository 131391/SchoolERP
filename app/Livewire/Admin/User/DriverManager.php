<?php

namespace App\Livewire\Admin\User;

use App\Enums\UserRole;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class DriverManager extends Component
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
    public string $about = '';
    public $photo;

    protected function rules(): array
    {
        $userId = $this->editingId ? Driver::find($this->editingId)?->user_id : null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => $this->editingId ? 'nullable|string|min:6' : 'required|string|min:6',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'about' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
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
            'gender', 'blood_group', 'about', 'photo'
        ]);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $driver = Driver::with('user')->findOrFail($id);
        $this->editingId = $driver->id;
        $this->name = $driver->user->name;
        $this->email = $driver->user->email;
        $this->phone = $driver->user->phone ?? '';
        $this->address = $driver->user->address ?? '';
        $this->gender = $driver->user->gender ?? '';
        $this->blood_group = $driver->user->blood_group ?? '';
        $this->about = $driver->about ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        DB::transaction(function () use ($schoolId) {
            if ($this->editingId) {
                $driver = Driver::with('user')->findOrFail($this->editingId);
                
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'gender' => $this->gender ?: null,
                    'blood_group' => $this->blood_group ?: null,
                ];
                if ($this->password) {
                    $userData['password'] = Hash::make($this->password);
                }
                if ($this->photo) {
                    $userData['avatar'] = $this->photo->store('avatars', 'public');
                }
                
                $driver->user->update($userData);
                $driver->update(['about' => $this->about]);
                
                session()->flash('success', 'Driver updated.');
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
                
                if ($this->photo) {
                    $userData['avatar'] = $this->photo->store('avatars', 'public');
                }
                
                $user = User::create($userData);
                $user->assignRole(UserRole::Driver->value);

                Driver::create([
                    'user_id' => $user->id,
                    'school_id' => $schoolId,
                    'about' => $this->about,
                ]);

                session()->flash('success', 'Driver created.');
            }
        });

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        $driver = Driver::findOrFail($id);
        $driver->user->delete();
        session()->flash('success', 'Driver deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        
        $drivers = Driver::where('school_id', $schoolId)
            ->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->with(['user', 'vehicles'])
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.user.driver-manager', compact('drivers'));
    }
}
