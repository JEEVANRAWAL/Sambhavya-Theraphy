<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->paginate(15);

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('id')->get();

        return view('admin.user.add', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(UserRole::names())],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->syncRoles($validated['role']);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load('roles');

        return view('admin.user.view', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('id')->get();

        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::in(UserRole::names())],
        ]);

        if ($this->wouldRemoveLastSuperAdmin($user, $validated['role'])) {
            return redirect()->back()->withInput()->withErrors('The last Super admin cannot be moved to another role.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (filled($validated['password'] ?? null)) {
            $user->update(['password' => $validated['password']]);
        }

        $user->syncRoles($validated['role']);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->is(Auth::user())) {
            return redirect()->route('user.index')->withErrors('You cannot delete your own account.');
        }

        if ($this->wouldRemoveLastSuperAdmin($user)) {
            return redirect()->route('user.index')->withErrors('The last Super admin cannot be deleted.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Determine whether the change would leave the panel without a Super admin.
     *
     * @param  string|null  $newRole  The role the user is moving to, or null when being deleted.
     */
    private function wouldRemoveLastSuperAdmin(User $user, ?string $newRole = null): bool
    {
        if (! $user->isSuperAdmin() || $newRole === UserRole::SuperAdmin->value) {
            return false;
        }

        return User::role(UserRole::SuperAdmin->value)->count() <= 1;
    }
}
