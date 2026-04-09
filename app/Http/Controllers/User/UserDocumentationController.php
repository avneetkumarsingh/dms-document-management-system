<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Models\Project;
use App\Services\LaRecipeExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserDocumentationController extends Controller
{
    public function index()
    {
        $documentations = Documentation::where('created_by', auth()->id())
            ->with('project')
            ->latest()
            ->paginate(10);

        $totalCount     = Documentation::where('created_by', auth()->id())->count();
        $publishedCount = Documentation::where('created_by', auth()->id())->where('status', 'published')->count();
        $draftCount     = Documentation::where('created_by', auth()->id())->where('status', 'draft')->count();

        return view('user.documentations.index', compact(
            'documentations', 'totalCount', 'publishedCount', 'draftCount'
        ));
    }

    public function create(Request $request)
    {
        $projects = auth()->user()->projects()
            ->where('projects.status', 'active')
            ->get();

        $selectedProjectId = $request->get('project_id');

        return view('user.documentations.create', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'version'    => 'required|string|max:20',
            'status'     => 'required|in:draft,published',
        ]);

        auth()->user()->projects()->findOrFail($request->project_id);

        $documentation = Documentation::create([
            'project_id' => $validated['project_id'],
            'title'      => $validated['title'],
            'slug'       => Str::slug($validated['title']) . '-' . time(),
            'content'    => $validated['content'],
            'version'    => $validated['version'],
            'status'     => $validated['status'],
            'created_by' => auth()->id(),
        ]);

        if ($documentation->status === 'published') {
            app(LaRecipeExportService::class)->exportSingleDocumentation($documentation);
        }

        return redirect()->route('user.documentations.index')
            ->with('success', 'Documentation created successfully!');
    }

    public function show(Documentation $documentation)
    {
        abort_if($documentation->created_by !== auth()->id(), 403);
        $documentation->load([
            'project',
            'comments' => fn($query) => $query->latest(),
            'comments.user',
        ]);
        return view('user.documentations.show', compact('documentation'));
    }

    public function edit(Documentation $documentation)
    {
        abort_if($documentation->created_by !== auth()->id(), 403);

        $projects = auth()->user()->projects()
            ->where('projects.status', 'active')
            ->get();

        $documentation->load('project');
        return view('user.documentations.edit', compact('documentation', 'projects'));
    }

    public function update(Request $request, Documentation $documentation)
    {
        abort_if($documentation->created_by !== auth()->id(), 403);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'version'    => 'required|string|max:20',
            'status'     => 'required|in:draft,published',
        ]);

        $documentation->update($validated);

        return redirect()->route('user.documentations.index')
            ->with('success', 'Documentation updated successfully!');
    }

    public function destroy(Documentation $documentation)
    {
        abort_if($documentation->created_by !== auth()->id(), 403);
        $documentation->delete();

        return redirect()->route('user.documentations.index')
            ->with('success', 'Documentation deleted.');
    }

    // ─── README Import ────────────────────────────────────────────────────────
    public function importReadme(Request $request)
    {
        $request->validate([
            'readme'     => 'required|file|max:5120',
            'project_id' => 'required|exists:projects,id',
            'version'    => 'nullable|string|max:20',
            'status'     => 'required|in:draft,published',
        ]);

        // Check file extension manually
        $extension = strtolower($request->file('readme')->getClientOriginalExtension());
        if (!in_array($extension, ['md', 'txt'])) {
            return back()->withErrors(['readme' => 'Only .md or .txt files are allowed.'])->withInput();
        }

        // Check user belongs to project
        $project = auth()->user()->projects()->findOrFail($request->project_id);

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

        $documentation = Documentation::create([
            'project_id' => $project->id,
            'title'      => $title,
            'slug'       => $slug,
            'content'    => $content,
            'version'    => $version,
            'status'     => $request->status,
            'created_by' => auth()->id(),
        ]);

        if ($documentation->status === 'published') {
            app(LaRecipeExportService::class)->exportSingleDocumentation($documentation);
        }

        return redirect()->route('user.documentations.index')
            ->with('success', "README \"{$title}\" imported successfully.");
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $path = $request->file('image')->store('documentation-images', 'public');

        return response()->json([
            'success' => true,
            'url'     => Storage::url($path),
        ]);
    }
}