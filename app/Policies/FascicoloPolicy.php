<?php

namespace App\Policies;

use App\Models\Fascicolo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FascicoloPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list fascicoli');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Fascicolo $fascicolo): bool
    {
        return $user->hasPermissionTo('view fascicoli');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create fascicoli');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Fascicolo $fascicolo): bool
    {
        return $user->hasPermissionTo('update fascicoli');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Fascicolo $fascicolo): bool
    {
        return $user->hasPermissionTo('delete fascicoli');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Fascicolo $fascicolo): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Fascicolo $fascicolo): bool
    {
        return false;
    }
}
