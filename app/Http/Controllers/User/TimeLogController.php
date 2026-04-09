<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\TimeLog;
use Illuminate\Http\Request;

class TimeLogController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'log_date' => 'required|date',
            'hours_spent' => 'required|numeric|min:0.5|max:24',
            'notes' => 'nullable|string|max:500',
        ]);

        // Verify user is assigned to this project
        $project = auth()->user()->projects()->findOrFail($request->project_id);

        TimeLog::create([
            'user_id' => auth()->id(),
            'project_id' => $request->project_id,
            'log_date' => $request->log_date,
            'hours_spent' => $request->hours_spent,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Time logged successfully!');
    }

    public function destroy(TimeLog $timeLog)
    {
        // Ensure the time log belongs to the authenticated user
        if ($timeLog->user_id !== auth()->id()) {
            abort(403, 'You are not authorized to delete this time log.');
        }

        $timeLog->delete();

        return redirect()->back()->with('success', 'Time log deleted.');
    }
}