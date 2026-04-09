<?php

namespace App\Services;

use App\Models\Documentation;
use App\Models\Project;

class MarkdownGenerator
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function generate(Project $project, Documentation $doc)
{
    $dir = resource_path("docs/{$project->slug}");
    if (!file_exists($dir)) mkdir($dir, 0755, true);

    file_put_contents("$dir/{$doc->slug}.md", $doc->content);
}

}
