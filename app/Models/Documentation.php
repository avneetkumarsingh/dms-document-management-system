<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\LaRecipeExportService;

class Documentation extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'slug',
        'content',
        'status',
        'created_by',
        'version',
    ];

    protected static function booted()
    {
        // Auto-export to LaRecipe when documentation is saved
        static::saved(function ($documentation) {
            if ($documentation->status === 'published') {
                app(LaRecipeExportService::class)->exportSingleDocumentation($documentation);
            }
        });

        // Remove from LaRecipe when documentation is deleted
        static::deleted(function ($documentation) {
            app(LaRecipeExportService::class)->removeDocumentation($documentation);
        });
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(DocumentationComment::class);
    }
}
