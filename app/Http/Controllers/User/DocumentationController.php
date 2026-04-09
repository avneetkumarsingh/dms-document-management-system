<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentationController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project);
        $documentations = $project->documentations;
        return view('user.documentations.index', compact('project', 'documentations'));
    }

    public function create(Project $project)
    {
        $this->authorize('update', $project);
        return view('user.documentations.create', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['created_by'] = auth()->id();

        $project->documentations()->create($validated);

        return redirect()->route('projects.documentations.index', $project)->with('success', 'Documentation created successfully.');
    }

    public function edit(Project $project, Documentation $documentation)
    {
        $this->authorize('update', $project);
        return view('user.documentations.edit', compact('project', 'documentation'));
    }

    public function update(Request $request, Project $project, Documentation $documentation)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $documentation->update($validated);

        return redirect()->route('projects.documentations.index', $project)->with('success', 'Documentation updated successfully.');
    }

    public function destroy(Project $project, Documentation $documentation)
    {
        $this->authorize('update', $project);
        $documentation->delete();

        return redirect()->route('projects.documentations.index', $project)->with('success', 'Documentation deleted successfully.');
    }
}