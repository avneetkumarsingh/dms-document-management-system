<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * List all users (excluding admin accounts).
     */
    public function index()
    {
        $users = User::with(['projects', 'documentations'])
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $projects = Project::orderBy('name')->get();
        return view('admin.users.create', compact('projects'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'          => ['required', 'confirmed', Rules\Password::defaults()],
            'role'              => ['required', 'in:developer,sales'],
            'status'            => ['required', 'in:active,inactive'],
            'profile_picture'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'projects'          => ['nullable', 'array'],
            'projects.*'        => ['exists:projects,id'],
        ]);

        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ];

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile-pictures', $filename, 'public');
            $data['profile_picture'] = $path;
        }

        $user = User::create($data);

        // Assign selected projects; if none chosen, assign all active projects
        if ($request->filled('projects')) {
            $user->projects()->sync($request->projects);
        } else {
            $activeProjectIds = Project::where('status', 'active')->pluck('id');
            if ($activeProjectIds->isNotEmpty()) {
                $user->projects()->sync($activeProjectIds);
            }
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Show a single user's detail page.
     */
    public function show(User $user)
    {
        $user->load(['projects', 'documentations', 'timeLogs']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(User $user)
    {
        $projects = Project::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'projects'));
    }

    /**
     * Update a user's information.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role'              => ['required', 'in:developer,sales'],
            'status'            => ['required', 'in:active,inactive'],
            'profile_picture'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'projects'          => ['nullable', 'array'],
            'projects.*'        => ['exists:projects,id'],
        ];

        // Only validate password if provided
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Rules\Password::defaults()];
        }

        $validated = $request->validate($rules);

        // Update user fields
        $user->name   = $validated['name'];
        $user->email  = $validated['email'];
        $user->role   = $validated['role'];
        $user->status = $validated['status'];

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile-pictures', $filename, 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        // Sync projects
        if ($request->filled('projects')) {
            $user->projects()->sync($request->projects);
        } else {
            $user->projects()->detach();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Toggle a user's active / inactive status.
     */
    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $user->update(['status' => $request->status]);

        return back()->with('success', 'User status updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        // Detach from all projects before deleting
        $user->projects()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}