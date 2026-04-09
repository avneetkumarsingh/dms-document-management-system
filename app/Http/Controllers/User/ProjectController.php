<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TimeLog;
use App\Models\Documentation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        // Get projects assigned to the current user with additional data
        $projects = auth()->user()->projects()
            ->withCount(['documentations as my_docs_count' => function($q) {
                $q->where('created_by', auth()->id());
            }])
            ->with(['timeLogs' => function($q) {
                $q->where('user_id', auth()->id());
            }])
            ->get();

        return view('user.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        // Check if user is assigned to this project
        if (!auth()->user()->projects->contains($project->id)) {
            abort(403, 'You are not assigned to this project.');
        }

        // Get user's time logs for this project
        $myTimeLogs = TimeLog::where('user_id', auth()->id())
            ->where('project_id', $project->id)
            ->orderBy('log_date', 'desc')
            ->get();

        $myHours = $myTimeLogs->sum('hours_spent');

        // Get user's documentations for this project
        $myDocs = Documentation::where('created_by', auth()->id())
            ->where('project_id', $project->id)
            ->with('project')
            ->get();

        // Get total docs for this project
        $allDocs = Documentation::where('project_id', $project->id)->count();

        return view('user.projects.show', compact(
            'project', 'myTimeLogs', 'myHours', 'myDocs', 'allDocs'
        ));
    }

    public function edit(Project $project)
    {
        // Check if user is assigned to this project
        if (!auth()->user()->projects->contains($project->id)) {
            abort(403, 'You are not assigned to this project.');
        }
        return view('user.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        // Check if user is assigned to this project
        if (!auth()->user()->projects->contains($project->id)) {
            abort(403, 'You are not assigned to this project.');
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $project->update($validated);
        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }
}