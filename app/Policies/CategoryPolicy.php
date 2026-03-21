<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     * User must be authenticated and belong to a business.
     */
    public function viewAny(User $user): bool
    {
        return $user->business_id !== null;
    }

    /**
     * Determine whether the user can view the model.
     * CRITICAL: Prevents IDOR - user can only view categories from their own business.
     */
    public function view(User $user, Category $category): bool
    {
        return $user->business_id === $category->business_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->business_id !== null;
    }

    /**
     * Determine whether the user can update the model.
     * CRITICAL: Prevents IDOR - user can only update categories from their own business.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->business_id === $category->business_id;
    }

    /**
     * Determine whether the user can delete the model.
     * CRITICAL: Prevents IDOR - user can only delete categories from their own business.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->business_id === $category->business_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Category $category): bool
    {
        return $user->business_id === $category->business_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return $user->business_id === $category->business_id;
    }
}
