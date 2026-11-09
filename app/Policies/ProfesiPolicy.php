<?php

namespace App\Policies;

use App\Models\Profesi;
use App\Models\User;

class ProfesiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Profesi');
    }

    public function view(User $user, Profesi $profesi): bool
    {
        return $user->can('View Profesi');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Profesi');
    }

    public function update(User $user, Profesi $profesi): bool
    {
        return $user->can('Update Profesi');
    }

    public function delete(User $user, Profesi $profesi): bool
    {
        return $user->can('Delete Profesi');
    }

    public function restore(User $user, Profesi $profesi): bool
    {
        return $user->hasRole('Administrator');
    }

    public function forceDelete(User $user, Profesi $profesi): bool
    {
        return $user->hasRole('Administrator');
    }
}
