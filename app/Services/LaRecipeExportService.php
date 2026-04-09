<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Documentation;
use App\Services\HtmlToMarkdownService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LaRecipeExportService
{
    protected $docsPath;
    protected $version;

    public function __construct()
    {
        $this->docsPath = resource_path('docs');
        $this->version = config('larecipe.versions.default', '1.0');
    }

    /**
     * Export all project documentation to LaRecipe
     */
    public function exportAllDocumentation()
    {
        $projects = Project::with(['documentations' => function($query) {
            $query->where('status', 'published');
        }])->get();

        $this->createNavigationFile($projects);

        foreach ($projects as $project) {
            $this->exportProjectDocumentation($project);
        }
    }


    /**
     * Export only the current user's documentation to LaRecipe
     */
    public function exportUserDocumentation($userId)
    {
        // Only get projects assigned to this user
        $projects = \App\Models\Project::whereHas('users', function($query) use ($userId) {
            $query->where('users.id', $userId);
        })->with(['documentations' => function($query) use ($userId) {
            $query->where('created_by', $userId)->where('status', 'published');
        }])->get();

        $this->createNavigationFile($projects, $userId);

        foreach ($projects as $project) {
            $this->exportProjectDocumentation($project, $userId);
        }
    }

    /**
     * Export documentation for sales user - all published docs in assigned projects
     */
    public function exportSalesDocumentation($userId)
    {
        // Only get projects assigned to this user, but don't filter docs by creator
        $projects = \App\Models\Project::whereHas('users', function($query) use ($userId) {
            $query->where('users.id', $userId);
        })->with(['documentations' => function($query) {
            $query->where('status', 'published');
        }])->get();

        $this->createNavigationFile($projects, null); // No user filter for navigation

        foreach ($projects as $project) {
            $this->exportProjectDocumentationForSales($project);
        }
    }

    /**
     * Export specific project documentation to LaRecipe (optionally filtered by user)
     */
    public function exportProjectDocumentation(Project $project, $userId = null)
    {
        $version = 'project-' . $project->id;
        $projectPath = $this->docsPath . '/' . $version . '/' . Str::slug($project->name);
        if (!File::exists($projectPath)) {
            File::makeDirectory($projectPath, 0755, true);
        }
        $this->createProjectOverview($project, $projectPath, $userId);
        // Only export docs created by this user
        $docsQuery = $project->documentations()->where('status', 'published');
        if ($userId) {
            $docsQuery->where('created_by', $userId);
        }
        foreach ($docsQuery->get() as $doc) {
            $this->exportDocumentation($doc, $projectPath, $version);
        }
        // Create navigation for this project only
        $this->createProjectNavigationFile($project, $version, $userId);
    }

    /**
     * Export all published project documentation for sales users
     */
    public function exportProjectDocumentationForSales(Project $project)
    {
        $version = 'project-' . $project->id;
        $projectPath = $this->docsPath . '/' . $version . '/' . Str::slug($project->name);
        if (!File::exists($projectPath)) {
            File::makeDirectory($projectPath, 0755, true);
        }
        $this->createProjectOverview($project, $projectPath, null);
        // Export ALL published docs (no creator filter)
        $docsQuery = $project->documentations()->where('status', 'published');
        foreach ($docsQuery->get() as $doc) {
            $this->exportDocumentation($doc, $projectPath, $version);
        }
        // Create navigation for this project
        $this->createProjectNavigationFile($project, $version, null);
    }


    /**
     * Create project overview file (optionally filtered by user)
     */
    protected function createProjectOverview(Project $project, $projectPath, $userId = null)
    {
        $version = 'project-' . $project->id;
        $content = "# {$project->name}\n\n";
        $content .= "---\n\n";
        if ($project->description) {
            $content .= "## Project Description\n\n";
            $content .= "{$project->description}\n\n";
        }
        $content .= "## Documentation\n\n";
        $docsQuery = $project->documentations()->where('status', 'published');
        if ($userId) {
            $docsQuery->where('created_by', $userId);
        }
        $docs = $docsQuery->get();
        foreach ($docs as $doc) {
            $docSlug = Str::slug($doc->title);
            $content .= "- [{$doc->title}](/docs/{$version}/" . Str::slug($project->name) . "/{$docSlug}/introduction)\n";
        }
        File::put($projectPath . '/overview.md', $content);
    }

    /**
     * Export individual documentation, breaking it into sections
     */
    protected function exportDocumentation(Documentation $doc, $projectPath, $version)
    {
        // Convert HTML content to Markdown
        $markdown = $this->convertDocumentationContent($doc->content, $projectPath);
        
        // Extract sections from the markdown content
        $sections = $this->extractSectionsFromMarkdown($markdown);
        
        // Create introduction page (main document)
        $this->createDocumentationIntroduction($doc, $projectPath, $markdown, $version);
        
        // Create individual section files
        if (!empty($sections)) {
            foreach ($sections as $section) {
                $this->createSectionFile($doc, $projectPath, $section, $version);
            }
        }
    }

    /**
     * Extract sections from markdown content based on h2 headings
     */
    private function extractSectionsFromMarkdown(string $markdown): array
    {
        $sections = [];
        
        // Split by h2 headings (## ) but capture the heading content properly
        $parts = preg_split('/^## /m', $markdown, -1, PREG_SPLIT_NO_EMPTY);
        
        // Skip the first part as it's the introduction content before any ## heading
        array_shift($parts);
        
        foreach ($parts as $index => $part) {
            if (trim($part) === '') continue;
            
            // First line is the heading - extract just the text, not markdown formatting
            $lines = explode("\n", $part, 2);
            $heading = trim($lines[0]);
            
            // Clean section title first (remove numbering)
            $heading = $this->cleanSectionTitle($heading);
            
            // Remove markdown formatting from heading (bold, italic, emojis, etc.)
            $heading = preg_replace('/\*\*([^*]+)\*\*/', '$1', $heading); // Remove bold
            $heading = preg_replace('/\*([^*]+)\*/', '$1', $heading);     // Remove italic
            $heading = preg_replace('/[^\w\s\-]/u', '', $heading);        // Remove emojis and special chars
            
            $content = isset($lines[1]) ? $lines[1] : '';
            
            if (!empty($heading)) {
                $sections[] = [
                    'title' => $heading,
                    'content' => $content,
                    'slug' => Str::slug($heading)
                ];
            }
        }
        
        return $sections;
    }

    private function cleanSectionTitle(string $title): string
    {
        return trim(preg_replace('/^\d+\.\s*/', '', $title));
    }

    /**
     * Create introduction page for documentation
     */
    private function createDocumentationIntroduction(Documentation $doc, $projectPath, string $fullContent, $version)
    {
        $filename = Str::slug($doc->title) . '/introduction.md';
        $filepath = $projectPath . '/' . $filename;
        
        // Ensure subdirectory exists
        $docDir = dirname($filepath);
        if (!File::exists($docDir)) {
            File::makeDirectory($docDir, 0755, true);
        }
        
        $content = "# {$doc->title}\n\n";
        $content .= "---\n\n";
        $content .= $fullContent;
        $content .= "\n\n";
        $content .= "> **Created:** " . $doc->created_at->format('F j, Y') . "\n";
        $content .= "> **Last Updated:** " . $doc->updated_at->format('F j, Y') . "\n";
        
        File::put($filepath, $content);
    }

    /**
     * Create individual section file
     */
    private function createSectionFile(Documentation $doc, $projectPath, array $section, $version)
    {
        $filename = Str::slug($doc->title) . '/' . $section['slug'] . '.md';
        $filepath = $projectPath . '/' . $filename;
        
        // Ensure subdirectory exists
        $docDir = dirname($filepath);
        if (!File::exists($docDir)) {
            File::makeDirectory($docDir, 0755, true);
        }
        
        $content = "# " . $section['title'] . "\n\n";
        $content .= "---\n\n";
        $content .= trim($section['content']) . "\n\n";
        $content .= "[Back to {$doc->title}](/docs/{$version}/" . Str::slug($doc->project->name) . "/" . Str::slug($doc->title) . "/introduction)\n";
        
        File::put($filepath, $content);
    }

    protected function convertDocumentationContent(string $content, string $projectPath): string
    {
        if ($this->isMarkdownContent($content)) {
            $markdown = $content;
        } else {
            $markdownService = new HtmlToMarkdownService();
            $markdown = $markdownService->convert($content);
        }

        return $this->copyStorageImagesIntoDocs($markdown, $projectPath);
    }

    protected function isMarkdownContent(string $content): bool
    {
        // Only treat content as markdown if it is not HTML and contains markdown patterns.
        if (preg_match('/<[^>]+>/', $content)) {
            return false;
        }

        return (bool) preg_match('/(^|\n)(#{1,6}\s+|\*\s+|\-\s+|\d+\.\s+|```|>\s+)/', $content);
    }

    protected function copyStorageImagesIntoDocs(string $markdown, string $projectPath): string
    {
        return preg_replace_callback(
            '/!\[([^\]]*)\]\((?:https?:\/\/[^\/]+)?(\/storage\/[^)\s]+)\)/',
            function ($matches) {
                $altText = trim($matches[1]) ?: 'Image';
                $storagePath = $matches[2];

                return '![' . $altText . '](' . $storagePath . ')';
            },
            $markdown
        );
    }

    /**
     * Create main navigation file
     */
    protected function createNavigationFile($projects, $userId = null)
    {
        $content = "- ## Projects\n";
        foreach ($projects as $project) {
            // Always query for filtered docs
            $docsQuery = $project->documentations()->where('status', 'published');
            if ($userId) {
                $docsQuery->where('created_by', $userId);
            }
            $filteredDocs = $docsQuery->get();
            if ($filteredDocs->count() > 0) {
                $projectSlug = Str::slug($project->name);
                $content .= "    - [{$project->name}](/docs/{$this->version}/{$projectSlug}/overview)\n";
                foreach ($filteredDocs as $doc) {
                    $docSlug = Str::slug($doc->title);
                    // Link to the introduction page of the document
                    $content .= "        - [{$doc->title}](/docs/{$this->version}/{$projectSlug}/{$docSlug}/introduction)\n";
                    
                    // Extract sections for the navigation
                    $markdown = $this->convertDocumentationContent($doc->content, resource_path('docs'));
                    $sections = $this->extractSectionsFromMarkdown($markdown);
                    
                    // Add section links
                    foreach ($sections as $section) {
                        $content .= "            - [{$section['title']}](/docs/{$this->version}/{$projectSlug}/{$docSlug}/{$section['slug']})\n";
                    }
                }
            }
        }
        File::put($this->docsPath . '/' . $this->version . '/index.md', $content);
    }

    protected function createProjectNavigationFile(Project $project, $version, $userId = null)
    {
        $content = "- ## Project\n";
        $docsQuery = $project->documentations()->where('status', 'published');
        if ($userId) {
            $docsQuery->where('created_by', $userId);
        }
        $filteredDocs = $docsQuery->get();
        if ($filteredDocs->count() > 0) {
            $projectSlug = Str::slug($project->name);
            $content .= "    - [{$project->name}](/docs/{$version}/{$projectSlug}/overview)\n";
            foreach ($filteredDocs as $doc) {
                $docSlug = Str::slug($doc->title);
                // Link to the introduction page of the document
                $content .= "        - [{$doc->title}](/docs/{$version}/{$projectSlug}/{$docSlug}/introduction)\n";
                
                // Extract sections for the navigation
                $markdown = $this->convertDocumentationContent($doc->content, resource_path('docs'));
                $sections = $this->extractSectionsFromMarkdown($markdown);
                
                // Add section links
                foreach ($sections as $section) {
                    $content .= "            - [{$section['title']}](/docs/{$version}/{$projectSlug}/{$docSlug}/{$section['slug']})\n";
                }
            }
        }
        File::put($this->docsPath . '/' . $version . '/index.md', $content);
    }

    /**
     * Export single documentation update
     */
    public function exportSingleDocumentation(Documentation $documentation)
    {
        if ($documentation->status === 'published') {
            $this->exportProjectDocumentation($documentation->project);
        }
    }

    /**
     * Remove documentation from LaRecipe
     */
    public function removeDocumentation(Documentation $documentation)
    {
        $projectSlug = Str::slug($documentation->project->name);
        $docSlug = Str::slug($documentation->title);
        $dirPath = $this->docsPath . '/' . $this->version . '/' . $projectSlug . '/' . $docSlug;
        
        // Remove the entire documentation directory
        if (File::exists($dirPath)) {
            File::deleteDirectory($dirPath);
        }
        
        // Refresh navigation
        $this->exportAllDocumentation();
    }
}