<?php

namespace App\Providers;

use App\Models\Project;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $projectVersions = Project::query()
            ->pluck('id')
            ->map(fn($id) => 'project-' . $id)
            ->toArray();

        config(['larecipe.versions.published' => array_merge(['1.0'], $projectVersions)]);
    }
}
