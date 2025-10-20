<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->paginate(10);
        return view('admin.tables.user', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.tables.user-form', compact('roles'));
    }

    public function store(Request $request)
    {
        // Log incoming request for debugging
        Log::info('User store request received', ['request' => $request->all()]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            // modal/form does not include a password confirmation field, so remove 'confirmed'
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'status' => 'boolean'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        try {
            User::create($validated);
            Log::info('User created successfully', ['email' => $validated['email']]);

            return redirect()->route('admin.users.index')
                ->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create user', ['exception' => $e->getMessage(), 'payload' => $validated]);
            return back()->withInput()->withErrors(['error' => 'Failed to create user. Check logs for details.']);
        }
    }

    public function show(User $user)
    {
        return view('admin.tables.user-show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.tables.user-form', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            // modal/form does not include password confirmation, accept nullable password without confirmation
            'password' => 'nullable|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'status' => 'boolean'
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}