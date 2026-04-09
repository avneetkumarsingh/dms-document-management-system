<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'credentials',
        'owner_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
}

public function projects() {
    return $this->belongsToMany(Project::class);
}

public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }

    public function documentations()
    {
        return $this->hasMany(Documentation::class);
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class);
    }
}
