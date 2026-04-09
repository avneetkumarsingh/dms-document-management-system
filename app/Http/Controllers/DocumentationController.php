<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\DocumentationComment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DocumentationController extends Controller
{
    /**
     * Check if user is assigned to the project
     */
    private function checkAccess(Project $project)
    {
        if (!auth()->user()->projects->contains($project->id)) {
            abort(403, 'You are not assigned to this project.');
        }
    }

    public function index(Project $project)
    {
        $this->checkAccess($project);
        $documentations = $project->documentations;
        return view('user.documentations.index', compact('project', 'documentations'));
    }

    public function create(Project $project)
    {
        $this->checkAccess($project);

        if (auth()->user()->role === 'sales') {
            abort(403, 'Sales users cannot create documentation.');
        }

        $projects = auth()->user()->projects()
            ->where('projects.status', 'active')
            ->get();

        $selectedProjectId = $project->id;

        return view('user.documentations.create', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request, Project $project)
    {
        $this->checkAccess($project);

        if (auth()->user()->role === 'sales') {
            abort(403, 'Sales users cannot create documentation.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['project_id'] = $project->id;
        $validated['created_by'] = Auth::id();

        Documentation::create($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Documentation created successfully.');
    }

    public function show(Project $project, Documentation $documentation)
    {
        $this->checkAccess($project);
        $documentation->load([
            'project',
            'comments' => fn($query) => $query->latest(),
            'comments.user',
        ]);
        return view('user.documentations.show', compact('project', 'documentation'));
    }

    public function storeComment(Request $request, Project $project, Documentation $documentation)
    {
        $this->checkAccess($project);

        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        if ($documentation->project_id !== $project->id) {
            abort(404);
        }

        DocumentationComment::create([
            'documentation_id' => $documentation->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Your comment has been posted.');
    }

    public function edit(Project $project, Documentation $documentation)
    {
        $this->checkAccess($project);

        if (auth()->user()->role === 'sales') {
            abort(403, 'Sales users cannot edit documentation.');
        }

        return view('user.documentations.edit', compact('project', 'documentation'));
    }

    public function update(Request $request, Project $project, Documentation $documentation)
    {
        $this->checkAccess($project);

        if (auth()->user()->role === 'sales') {
            abort(403, 'Sales users cannot update documentation.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:documentations,slug,' . $documentation->id,
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $documentation->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Documentation updated successfully.');
    }

    public function destroy(Project $project, Documentation $documentation)
    {
        $this->checkAccess($project);

        if (auth()->user()->role === 'sales') {
            abort(403, 'Sales users cannot delete documentation.');
        }

        $documentation->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Documentation deleted successfully.');
    }
}
