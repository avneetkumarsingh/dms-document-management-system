<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\LaRecipeExportService;

class LaRecipeSyncDocumentation extends Command
{
    protected $signature = 'larecipe:sync';
    protected $description = 'Sync all published documentation to LaRecipe';

    public function handle()
    {
        $this->info('Starting LaRecipe documentation sync...');

        $version = config('larecipe.versions.default', '1.0');

        app(LaRecipeExportService::class)->exportAllDocumentation();

        $this->info("\n✓ LaRecipe documentation sync completed successfully!");
        $this->info('Documentation is available at: /docs/' . $version);
    }
}
