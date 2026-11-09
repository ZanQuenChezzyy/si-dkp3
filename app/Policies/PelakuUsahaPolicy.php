<?php

namespace App\Policies;

use App\Models\PelakuUsaha;
use App\Models\User;

class PelakuUsahaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Pelaku Usaha');
    }

    public function view(User $user, PelakuUsaha $pelakuUsaha): bool
    {
        return $user->can('View Pelaku Usaha');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Pelaku Usaha');
    }

    public function update(User $user, PelakuUsaha $pelakuUsaha): bool
    {
        return $user->can('Update Pelaku Usaha');
    }

    public function delete(User $user, PelakuUsaha $pelakuUsaha): bool
    {
        return $user->can('Delete Pelaku Usaha');
    }

    public function restore(User $user, PelakuUsaha $pelakuUsaha): bool
    {
        return $user->hasRole('Administrator');
    }

    public function forceDelete(User $user, PelakuUsaha $pelakuUsaha): bool
    {
        return $user->hasRole('Administrator');
    }
}
