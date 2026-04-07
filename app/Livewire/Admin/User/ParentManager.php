<?php

namespace App\Livewire\Admin\User;

use App\Enums\UserRole;
use App\Models\ParentProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class ParentManager extends Component
{
    use WithPagination;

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

    protected function rules(): array
    {
        $userId = $this->editingId ? ParentProfile::find($this->editingId)?->user_id : null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => $this->editingId ? 'nullable|string|min:6' : 'required|string|min:6',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password', 'phone', 'address']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $parent = ParentProfile::with('user')->findOrFail($id);
        $this->editingId = $parent->id;
        $this->name = $parent->user->name;
        $this->email = $parent->user->email;
        $this->phone = $parent->user->phone ?? '';
        $this->address = $parent->user->address ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        DB::transaction(function () use ($schoolId) {
            if ($this->editingId) {
                $parent = ParentProfile::with('user')->findOrFail($this->editingId);
                
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                ];
                if ($this->password) {
                    $userData['password'] = Hash::make($this->password);
                }
                
                $parent->user->update($userData);
                session()->flash('success', 'Parent updated.');
            } else {
                $userData = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'school_id' => $schoolId,
                    'phone' => $this->phone ?: null,
                    'address' => $this->address ?: null,
                    'status' => true,
                ];
                
                $user = User::create($userData);
                $user->assignRole(UserRole::Parent->value);

                ParentProfile::create([
                    'user_id' => $user->id,
                    'school_id' => $schoolId,
                ]);

                session()->flash('success', 'Parent created.');
            }
        });

        $this->showModal = false;
    }

    public function delete(int $id): void
    {
        $parent = ParentProfile::findOrFail($id);
        $parent->user->delete();
        session()->flash('success', 'Parent deleted.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        
        $parents = ParentProfile::where('school_id', $schoolId)
            ->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->with(['user', 'students.user'])
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.user.parent-manager', compact('parents'));
    }
}
