<?php

namespace App\Policies;

use App\Models\Contribuente;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ContribuentePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list contribuenti');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Contribuente $contribuente): bool
    {
        return $user->hasPermissionTo('view contribuenti');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create contribuenti');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Contribuente $contribuente): bool
    {
        return $user->hasPermissionTo('update contribuenti');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Contribuente $contribuente): bool
    {
        return $user->hasPermissionTo('delete contribuenti');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Contribuente $contribuente): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Contribuente $contribuente): bool
    {
        return false;
    }
}
