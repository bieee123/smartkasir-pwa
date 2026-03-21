<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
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
     * CRITICAL: Prevents IDOR - user can only view products from their own business.
     */
    public function view(User $user, Product $product): bool
    {
        return $user->business_id === $product->business_id;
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
     * CRITICAL: Prevents IDOR - user can only update products from their own business.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->business_id === $product->business_id;
    }

    /**
     * Determine whether the user can delete the model.
     * CRITICAL: Prevents IDOR - user can only delete products from their own business.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->business_id === $product->business_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        return $user->business_id === $product->business_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return $user->business_id === $product->business_id;
    }
}
