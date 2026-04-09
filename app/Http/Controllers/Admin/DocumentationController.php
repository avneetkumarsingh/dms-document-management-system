<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Models\Project;
use App\Models\User;
use App\Services\LaRecipeExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class DocumentationController extends Controller
{
    public function index()
    {
        $documentations = Documentation::with(['project', 'creator'])
            ->latest()
            ->paginate(15);

        $totalCount     = Documentation::count();
        $publishedCount = Documentation::where('status', 'published')->count();
        $draftCount     = Documentation::where('status', 'draft')->count();

        $byProject = Documentation::with(['project', 'creator'])
            ->get()
            ->groupBy('project_id');

        return view('admin.documentations.index', compact(
            'documentations', 'totalCount', 'publishedCount', 'draftCount', 'byProject'
        ));
    }

    public function create()
    {
        $projects = Project::orderBy('name')->get();
        $users    = User::where('role', '!=', 'admin')->orderBy('name')->get();
        return view('admin.documentations.create', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title'      => 'required|string|max:255',
            'slug'       => 'required|string|unique:documentations',
            'content'    => 'required|string',
            'status'     => 'required|in:draft,published',
            'created_by' => 'required|exists:users,id',
        ]);

        $doc = Documentation::create($validated);
        $this->syncToLaRecipe($doc);

        return redirect()->route('admin.documentations.index')
            ->with('success', 'Documentation created successfully.');
    }

    public function show(Documentation $documentation)
    {
        $documentation->load([
            'project',
            'creator',
            'comments' => fn($query) => $query->latest(),
            'comments.user',
        ]);
        return view('admin.documentations.show', compact('documentation'));
    }

    public function edit(Documentation $documentation)
    {
        return view('admin.documentations.edit', compact('documentation'));
    }

    public function update(Request $request, Documentation $documentation)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => 'required|string|unique:documentations,slug,' . $documentation->id,
            'content' => 'required|string',
            'status'  => 'required|in:draft,published',
        ]);

        $documentation->update($validated);
        $this->syncToLaRecipe($documentation);

        return redirect()->route('admin.documentations.index')
            ->with('success', 'Documentation updated successfully.');
    }

    public function destroy(Documentation $documentation)
    {
        $this->deleteFromLaRecipe($documentation);
        $documentation->delete();

        return redirect()->route('admin.documentations.index')
            ->with('success', 'Documentation deleted successfully.');
    }

    // ─── README Import ────────────────────────────────────────────────────────
    public function importReadme(Request $request)
    {
        $request->validate([
            'readme'     => 'required|file|mimetypes:text/plain,text/markdown,text/x-markdown|max:5120',
            'project_id' => 'required|exists:projects,id',
            'version'    => 'nullable|string|max:20',
            'status'     => 'required|in:draft,published',
            'created_by' => 'required|exists:users,id',
        ]);

        $raw = file_get_contents($request->file('readme')->getRealPath());

        // Extract title from first # heading
        preg_match('/^#\s+(.+)/m', $raw, $matches);
        $title = isset($matches[1])
            ? trim($matches[1])
            : pathinfo($request->file('readme')->getClientOriginalName(), PATHINFO_FILENAME);

        // Remove heading from content
        $content = ltrim(preg_replace('/^#\s+.+\n?/m', '', $raw, 1));

        // Auto-detect version
        $version = $request->version ?: '1.0';
        if (preg_match('/(?:version|v)\s*([0-9]+\.[0-9]+(?:\.[0-9]+)?)/i', $content, $vMatch)) {
            $version = $vMatch[1];
        }

        // Unique slug
        $base  = Str::slug($title);
        $slug  = $base;
        $count = 1;
        while (Documentation::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $count++;
        }

        $doc = Documentation::create([
            'project_id' => $request->project_id,
            'title'      => $title,
            'slug'       => $slug,
            'content'    => $content,
            'version'    => $version,
            'status'     => $request->status,
            'created_by' => $request->created_by,
        ]);

        $this->syncToLaRecipe($doc);

        return redirect()->route('admin.documentations.index')
            ->with('success', "README \"{$title}\" imported successfully.");
    }

    // ─── LaRecipe Sync ────────────────────────────────────────────────────────
    private function syncToLaRecipe($doc)
    {
        if (!$doc->project) {
            return;
        }

        $exportService = app(LaRecipeExportService::class);

        if ($doc->status === 'published') {
            $exportService->exportSingleDocumentation($doc);
        } else {
            $exportService->removeDocumentation($doc);
        }
    }

    private function updateLaRecipeNavigation()
    {
        $version = config('larecipe.versions.default', '1.0');
        $docsPath = resource_path("docs/{$version}");

        // Get all projects with published docs
        $projects = \App\Models\Project::with(['documentations' => function($query) {
            $query->where('status', 'published');
        }])->get();

        $content = "- ## Get Started\n";
        $content .= "    - [Overview](/docs/{$version}/overview)\n\n";
        $content .= "- ## Projects\n";

        foreach ($projects as $project) {
            if ($project->documentations->count() > 0) {
                $projectSlug = Str::slug($project->name);
                $content .= "    - [{$project->name}](/docs/{$version}/{$projectSlug}/overview)\n";
                
                foreach ($project->documentations as $doc) {
                    $docSlug = Str::slug($doc->title);
                    $content .= "        - [{$doc->title}](/docs/{$version}/{$projectSlug}/{$docSlug})\n";
                }
            }
        }

        File::put($docsPath . '/index.md', $content);
        
        // Also create root overview
        $this->createRootOverview();
    }

    private function createProjectOverview(Project $project)
    {
        $version     = config('larecipe.versions.default', '1.0');
        $projectSlug = Str::slug($project->name);
        $directory   = resource_path("docs/{$version}/{$projectSlug}");

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $content = "# {$project->name}\n\n";
        $content .= "---\n\n";
        
        if ($project->description) {
            $content .= "## Project Description\n\n";
            $content .= "{$project->description}\n\n";
        }

        $content .= "## Documentation\n\n";
        
        foreach ($project->documentations()->where('status', 'published')->get() as $doc) {
            $docSlug = Str::slug($doc->title);
            $content .= "- [{$doc->title}](/docs/{$version}/{$projectSlug}/{$docSlug})\n";
        }

        File::put("{$directory}/overview.md", $content);
    }

    private function deleteFromLaRecipe($doc)
    {
        if (!$doc->project) return;

        $version  = config('larecipe.versions.default', '1.0');
        $filePath = resource_path("docs/{$version}/" . Str::slug($doc->project->name) . '/' . Str::slug($doc->title) . '.md');

        if (File::exists($filePath)) File::delete($filePath);
        
        // Update navigation after deletion
        $this->updateLaRecipeNavigation();
    }

    private function createRootOverview()
    {
        $version = config('larecipe.versions.default', '1.0');
        $docsPath = resource_path("docs/{$version}");

        $content = "# DMS Documentation\n\n";
        $content .= "---\n\n";
        $content .= "Welcome to the Document Management System documentation.\n\n";
        $content .= "## Projects\n\n";

        $projects = \App\Models\Project::with(['documentations' => function($query) {
            $query->where('status', 'published');
        }])->get();

        foreach ($projects as $project) {
            if ($project->documentations->count() > 0) {
                $projectSlug = Str::slug($project->name);
                $content .= "- **[{$project->name}](/docs/{$version}/{$projectSlug}/overview)**: ";
                $content .= $project->documentations->count() . " documentation item(s)\n";
            }
        }

        File::put($docsPath . '/overview.md', $content);
    }
}