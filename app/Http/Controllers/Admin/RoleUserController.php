<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleUserRequest;
use App\Http\Requests\UpdateRoleUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class RoleUserController extends Controller
{
    public function index(string $role): View
    {
        abort_unless(in_array($role, UserRole::values(), true), 404);

        $query = User::query()->role($role);

        if (! auth()->user()?->hasRole(UserRole::Superadmin->value)) {
            $query->where('school_id', auth()->user()?->school_id);
        }

        return view('admin.users.index', [
            'role' => $role,
            'users' => $query->latest()->paginate(10),
        ]);
    }

    public function store(StoreRoleUserRequest $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, UserRole::values(), true), 404);

        $user = User::create([
            'school_id' => auth()->user()?->hasRole(UserRole::Superadmin->value)
                ? ($request->input('school_id') ?: null)
                : auth()->user()?->school_id,
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->string('phone')->toString() ?: null,
            'password' => Hash::make($request->string('password')->toString()),
            'status' => true,
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$role]);

        return back()->with('status', ucfirst($role).' created successfully.');
    }

    public function update(UpdateRoleUserRequest $request, string $role, User $user): RedirectResponse
    {
        abort_unless(in_array($role, UserRole::values(), true), 404);
        abort_unless($user->hasRole($role), 404);

        if (! auth()->user()?->hasRole(UserRole::Superadmin->value) && $user->school_id !== auth()->user()?->school_id) {
            abort(403);
        }

        $data = [
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->string('phone')->toString() ?: null,
            'status' => $request->boolean('status', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->string('password')->toString());
        }

        $user->update($data);

        return back()->with('status', ucfirst($role).' updated successfully.');
    }

    public function destroy(string $role, User $user): RedirectResponse
    {
        abort_unless(in_array($role, UserRole::values(), true), 404);
        abort_unless($user->hasRole($role), 404);

        if (! auth()->user()?->hasRole(UserRole::Superadmin->value) && $user->school_id !== auth()->user()?->school_id) {
            abort(403);
        }

        $user->delete();

        return back()->with('status', ucfirst($role).' deleted successfully.');
    }
}
