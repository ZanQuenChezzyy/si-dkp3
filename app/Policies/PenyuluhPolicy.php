<?php

namespace App\Policies;

use App\Models\Penyuluh;
use App\Models\User;

class PenyuluhPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Penyuluh');
    }

    public function view(User $user, Penyuluh $penyuluh): bool
    {
        return $user->can('View Penyuluh');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Penyuluh');
    }

    public function update(User $user, Penyuluh $penyuluh): bool
    {
        return $user->can('Update Penyuluh');
    }

    public function delete(User $user, Penyuluh $penyuluh): bool
    {
        return $user->can('Delete Penyuluh');
    }

    public function restore(User $user, Penyuluh $penyuluh): bool
    {
        return $user->hasRole('Administrator');
    }

    public function forceDelete(User $user, Penyuluh $penyuluh): bool
    {
        return $user->hasRole('Administrator');
    }
}
