<?php

namespace App\Policies;

use App\Models\RastreabilidadesDraft;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RastreabilidadesDraftPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RastreabilidadesDraft $rastreabilidadesDraft): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return $rastreabilidadesDraft->responsavel_criacao == $user->id;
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
    public function update(User $user, RastreabilidadesDraft $rastreabilidadesDraft): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return $rastreabilidadesDraft->responsavel_criacao == $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RastreabilidadesDraft $rastreabilidadesDraft): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return $rastreabilidadesDraft->responsavel_criacao == $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, RastreabilidadesDraft $rastreabilidadesDraft): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return $rastreabilidadesDraft->responsavel_criacao == $user->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, RastreabilidadesDraft $rastreabilidadesDraft): bool
    {
        if ($user->hasPermission('root'))
            return true;
        return $rastreabilidadesDraft->responsavel_criacao == $user->id;
    }
}
