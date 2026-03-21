<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    /**
     * Determine whether the user can view any models.
     * Users can only view their own business.
     */
    public function viewAny(User $user): bool
    {
        return $user->business_id !== null;
    }

    /**
     * Determine whether the user can view the model.
     * CRITICAL: Users can only view their own business.
     */
    public function view(User $user, Business $business): bool
    {
        return $user->business_id === $business->id;
    }

    /**
     * Determine whether the user can create models.
     * Users cannot create additional businesses (single business per user).
     */
    public function create(User $user): bool
    {
        return false; // Business is created automatically on registration
    }

    /**
     * Determine whether the user can update the model.
     * CRITICAL: Users can only update their own business.
     */
    public function update(User $user, Business $business): bool
    {
        return $user->business_id === $business->id;
    }

    /**
     * Determine whether the user can delete the model.
     * Users cannot delete their business (soft delete may be added later).
     */
    public function delete(User $user, Business $business): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Business $business): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Business $business): bool
    {
        return false;
    }
}
