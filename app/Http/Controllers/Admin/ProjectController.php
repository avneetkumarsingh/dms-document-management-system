<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Str;
use App\Models\User;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with(['users', 'documentations', 'timeLogs'])->get();
        $users = User::all();
        return view('admin.projects.index', compact('projects', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.projects.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credentials' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,on_hold',
            'assigned_users' => 'nullable|array',
            'assigned_users.*' => 'exists:users,id',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['owner_id'] = auth()->id();

        $project = Project::create($validated);

        $assignedUsers = $request->input('assigned_users', []);
        $assignedUsers[] = auth()->id();
        $project->users()->sync(array_unique($assignedUsers));

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load(['users', 'documentations.creator', 'timeLogs.user']);
        $totalTime = $project->timeLogs->sum('hours_spent');
        return view('admin.projects.show', compact('project', 'totalTime'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $users = User::all();
        $assignedUsers = $project->users->pluck('id')->toArray();
        return view('admin.projects.edit', compact('project', 'users', 'assignedUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credentials' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,on_hold',
            'assigned_users' => 'nullable|array',
            'assigned_users.*' => 'exists:users,id',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['name'], $project->id);

        $project->update($validated);

        $assignedUsers = $request->input('assigned_users', []);
        $assignedUsers[] = $project->owner_id;
        $project->users()->sync(array_unique($assignedUsers));

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    public function removeUser(Project $project, User $user)
    {
        $project->users()->detach($user->id);
        return back()->with('success', 'User removed from project successfully.');
    }

    protected function generateUniqueSlug(string $name, int $projectId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (Project::where('slug', $slug)
            ->when($projectId, fn($query) => $query->where('id', '!=', $projectId))
            ->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}

