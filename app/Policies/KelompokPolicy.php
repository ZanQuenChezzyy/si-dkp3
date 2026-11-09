<?php

namespace App\Policies;

use App\Models\Kelompok;
use App\Models\User;

class KelompokPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Kelompok');
    }

    public function view(User $user, Kelompok $kelompok): bool
    {
        return $user->can('View Kelompok');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Kelompok');
    }

    public function update(User $user, Kelompok $kelompok): bool
    {
        return $user->can('Update Kelompok');
    }

    public function delete(User $user, Kelompok $kelompok): bool
    {
        return $user->can('Delete Kelompok');
    }

    public function restore(User $user, Kelompok $kelompok): bool
    {
        return $user->hasRole('Administrator');
    }

    public function forceDelete(User $user, Kelompok $kelompok): bool
    {
        return $user->hasRole('Administrator');
    }
}
