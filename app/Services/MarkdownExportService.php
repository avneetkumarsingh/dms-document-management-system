<?php

namespace App\Services;

use App\Models\Documentation;
use Illuminate\Support\Facades\Storage;

class MarkdownExportService
{
    public function exportProject($project)
    {
        $basePath = resource_path('docs/' . $project->slug);

        if (!is_dir($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $indexContent = "# {$project->name}\n\n{$project->description}";
        file_put_contents("{$basePath}/index.md", $indexContent);

        $sidebarContent = "- [Home](index.md)\n";

        foreach ($project->documentations as $doc) {
            $docPath = "{$basePath}/{$doc->slug}.md";
            file_put_contents($docPath, $doc->content);
            $sidebarContent .= "- [{$doc->title}]({$doc->slug}.md)\n";
        }

        file_put_contents("{$basePath}/_sidebar.md", $sidebarContent);
    }
}