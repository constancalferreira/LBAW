<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy {

    use HandlesAuthorization;

    /**
     * Determine if the given user can update the profile.
     */
    public function update(User $authUser, User $user): bool
    {
        // Only the user themselves or an admin can update
        return $authUser->id === $user->id || ($authUser->is_admin ?? false);
    }

    /**
     * Determine if the given user can delete the profile.
     */
    public function delete(User $authUser, User $user): bool
    {
        // Only the user themselves or an admin can delete
        return $authUser->id === $user->id || ($authUser->is_admin ?? false);
    }

    /**
     * Determine if the given user can add credit to the profile.
     */
    public function addCredit(User $authUser, User $user): bool
    {
        // Only the user themselves or an admin can add credit
        return $authUser->id === $user->id || ($authUser->is_admin ?? false);
    }
    
}
