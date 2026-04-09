<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\LaRecipeExportService;

class LaRecipeUserDocsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Get all project versions
        $projectVersions = [];
        $projects = \App\Models\Project::all();
        foreach ($projects as $project) {
            $projectVersions[] = 'project-' . $project->id;
        }
        $publishedVersions = array_merge(['1.0'], $projectVersions);
        config(['larecipe.versions.published' => $publishedVersions]);

        if (Auth::check() && Auth::user()->role !== 'admin') {
            // Export only the current user's docs
            app(LaRecipeExportService::class)->exportUserDocumentation(Auth::id());
        } elseif (Auth::check() && Auth::user()->role === 'admin') {
            // Export all docs for admin
            app(LaRecipeExportService::class)->exportAllDocumentation();
        }
        return $next($request);
    }
}
