<?php

namespace App\Policies;

use App\Models\RiwayatRegistrasi;
use App\Models\User;

class RiwayatRegistrasiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('View Any Riwayat Registrasi');
    }

    public function view(User $user, RiwayatRegistrasi $riwayatRegistrasi): bool
    {
        return $user->can('View Riwayat Registrasi');
    }

    public function create(User $user): bool
    {
        return $user->can('Create Riwayat Registrasi');
    }

    public function update(User $user, RiwayatRegistrasi $riwayatRegistrasi): bool
    {
        return $user->can('Update Riwayat Registrasi');
    }

    public function delete(User $user, RiwayatRegistrasi $riwayatRegistrasi): bool
    {
        return $user->can('Delete Riwayat Registrasi');
    }

    public function restore(User $user, RiwayatRegistrasi $riwayatRegistrasi): bool
    {
        return $user->hasRole('Administrator');
    }

    public function forceDelete(User $user, RiwayatRegistrasi $riwayatRegistrasi): bool
    {
        return $user->hasRole('Administrator');
    }
}
