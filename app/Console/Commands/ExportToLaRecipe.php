<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\LaRecipeExportService;

class ExportToLaRecipe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'docs:export {--project= : Export specific project by ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export documentation to LaRecipe format';

    protected $exportService;

    public function __construct(LaRecipeExportService $exportService)
    {
        parent::__construct();
        $this->exportService = $exportService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting documentation export to LaRecipe...');

        if ($projectId = $this->option('project')) {
            $project = \App\Models\Project::find($projectId);
            if (!$project) {
                $this->error("Project with ID {$projectId} not found.");
                return 1;
            }
            
            $this->info("Exporting documentation for project: {$project->name}");
            $this->exportService->exportProjectDocumentation($project);
        } else {
            $this->info('Exporting all documentation...');
            $this->exportService->exportAllDocumentation();
        }

        $this->info('Documentation export completed!');
        $this->info('You can view the documentation at: ' . url('/docs'));
        
        return 0;
    }
}
