<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user)
    {
        return true; // All users can view their projects
    }

    public function view(User $user, Project $project)
    {
        return $user->id === $project->owner_id || $project->users->contains($user);
    }

    public function create(User $user)
    {
        return $user->role === 'user' || $user->role === 'admin';
    }

    public function update(User $user, Project $project)
    {
        return $user->id === $project->owner_id || $user->role === 'admin';
    }

    public function delete(User $user, Project $project)
    {
        return $user->id === $project->owner_id || $user->role === 'admin';
    }
}