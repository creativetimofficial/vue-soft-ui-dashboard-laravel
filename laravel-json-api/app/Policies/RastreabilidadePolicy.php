<?php

namespace App\Policies;

use App\Models\Rastreabilidade;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RastreabilidadePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }


    public function teste($user,$rastreabilidade): bool{
        return true;
    }
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Rastreabilidade $rastreabilidade): bool
    {
        \Log::info('Policy check for view_rastreabilidade', [
            'user_id' => $user->id,
            'roles' => $user->roles()->pluck('name'),
            'permissions' => $user->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name'),
        ]);

        return true;
        if ($user->hasPermission('root'))
            return true;
        if ($user->hasPermission('view_rastreabilidade'))
            return true;
        if ($user->hasPermission('edit_rastreabilidade'))
            return true;
        if ($user->hasPermission('create_rastreabilidade'))
            return true;
        if ($user->hasPermission('delete_rastreabilidade'))
            return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasPermission('root'))
            return true;

        return $user->hasPermission('create_rastreabilidade');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Rastreabilidade $rastreabilidade): bool
    {
        if ($user->hasPermission('root'))
        return true;

    return $user->hasPermission('edit_rastreabilidade');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Rastreabilidade $rastreabilidade): bool
    {
        if ($user->hasPermission('root'))
            return true;

        return $user->hasPermission('delete_rastreabilidade');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Rastreabilidade $rastreabilidade): bool
    {
        \Log::info('Policy check for restore_rastreabilidade', [
            'user_id' => $user->id,
            'roles' => $user->roles()->pluck('name'),
            'permissions' => $user->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name'),
        ]);
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Rastreabilidade $rastreabilidade): bool
    {
        \log::info('Policy check for forceDelete_rastreabilidade', [
            'user_id' => $user->id,
            'roles' => $user->roles()->pluck('name'),
            'permissions' => $user->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name'),
        ]);
        return false;
    }
}
