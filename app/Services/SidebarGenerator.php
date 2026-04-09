<?php

namespace App\Services;

use App\Models\Documentation;
use App\Models\Project;

class SidebarGenerator {
    /**
     * Create a new class instance.
     */
    public function __construct(Project $project, Documentation $docs) {
        $content = "## Sections\n\n";
        foreach ($docs as $doc) {
            $content .= "- [{$doc->title}]({$doc->slug})\n";
        }
        file_put_contents(resource_path("docs/{$project->slug}/_sidebar.md"), $content);
    }
}
