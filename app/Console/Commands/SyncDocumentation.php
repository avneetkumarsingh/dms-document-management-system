<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Services\MarkdownExportService;
use Illuminate\Console\Command;

class SyncDocumentation extends Command
{
    protected $signature = 'docs:sync';
    protected $description = 'Sync documentation from the database to Markdown files';

    protected $markdownExportService;

    public function __construct(MarkdownExportService $markdownExportService)
    {
        parent::__construct();
        $this->markdownExportService = $markdownExportService;
    }

    public function handle()
    {
        $projects = Project::with('documentations')->get();

        foreach ($projects as $project) {
            $this->markdownExportService->exportProject($project);
            $this->info("Exported documentation for project: {$project->name}");
        }

        $this->info('Documentation sync complete.');
    }
}