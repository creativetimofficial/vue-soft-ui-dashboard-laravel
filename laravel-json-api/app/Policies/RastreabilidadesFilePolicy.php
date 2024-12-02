<?php

namespace App\Policies;

use App\Models\RastreabilidadesFile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RastreabilidadesFilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RastreabilidadesFile $rastreabilidadesFile): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasPermission('root'))
            return true;

        return $user->hasPermission('upload_files');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RastreabilidadesFile $rastreabilidadesFile): bool
    {
        return $user->hasPermission('root');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RastreabilidadesFile $rastreabilidadesFile): bool
    {
        if ($user->hasPermission('root'))
            return true;

        return $user->hasPermission('delete_file');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, RastreabilidadesFile $rastreabilidadesFile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, RastreabilidadesFile $rastreabilidadesFile): bool
    {
        return false;
    }
}
