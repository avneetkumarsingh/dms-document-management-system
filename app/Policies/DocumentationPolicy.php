<?php

namespace App\Policies;

use App\Models\Documentation;
use App\Models\User;

class DocumentationPolicy
{
    public function viewAny(User $user)
    {
        return true; // All users can view their documentation
    }

    public function view(User $user, Documentation $documentation)
    {
        return $user->role === 'admin' || $documentation->project->owner_id === $user->id;
    }

    public function create(User $user, Documentation $documentation)
    {
        return $user->id === $documentation->project->owner_id || $user->role === 'admin';
    }

    public function update(User $user, Documentation $documentation)
    {
        return $user->role === 'admin' || $documentation->project->owner_id === $user->id;
    }

    public function delete(User $user, Documentation $documentation)
    {
        return $user->role === 'admin' || $documentation->project->owner_id === $user->id;
    }
}