<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Str;

class UserProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = auth()->user()->projects()
            ->with(['documentations' => function($query) {
                $query->where('created_by', auth()->id());
            }, 'timeLogs' => function($query) {
                $query->where('user_id', auth()->id());
            }])
            ->withCount(['documentations' => function($query) {
                $query->where('created_by', auth()->id());
            }])
            ->get();

        return view('user.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['owner_id'] = auth()->id();

        $project = Project::create($validated);

        // Auto-assign the creator to the project
        $project->users()->attach(auth()->id());

        return redirect()->route('user.projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        if (!$project->users()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not assigned to this project.');
        }

        $project->load([
            'documentations',
            'timeLogs' => function($query) {
                $query->where('user_id', auth()->id());
            }
        ]);

        $projectDocs = $project->documentations;
        $myTimeLogs  = $project->timeLogs;
        $myHours     = $myTimeLogs->sum('hours_spent');
        $totalTime   = $myHours;
        $allDocs     = \App\Models\Documentation::where('project_id', $project->id)->count();

        return view('user.projects.show', compact(
            'project',
            'projectDocs',
            'myTimeLogs',
            'myHours',
            'totalTime',
            'allDocs'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        // Check if user is assigned to this project
        if (!$project->users()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not assigned to this project.');
        }

        return view('user.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        // Check if user is assigned to this project
        if (!$project->users()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not assigned to this project.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['name'], $project->id);

        $project->update($validated);

        return redirect()->route('user.projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Check if user is assigned to this project
        if (!$project->users()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not assigned to this project.');
        }

        // Only allow deletion if user is the owner
        if ($project->owner_id !== auth()->id()) {
            return redirect()->route('user.projects.index')->with('error', 'You can only delete projects you created.');
        }

        $project->delete();

        return redirect()->route('user.projects.index')->with('success', 'Project deleted successfully.');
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

