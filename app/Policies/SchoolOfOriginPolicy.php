<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SchoolOfOrigin;
use Illuminate\Auth\Access\HandlesAuthorization;

class SchoolOfOriginPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_school::of::origin');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('view_school::of::origin');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_school::of::origin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('update_school::of::origin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('delete_school::of::origin');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_school::of::origin');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('force_delete_school::of::origin');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_school::of::origin');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('restore_school::of::origin');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_school::of::origin');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, SchoolOfOrigin $schoolOfOrigin): bool
    {
        return $user->can('replicate_school::of::origin');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_school::of::origin');
    }
}
