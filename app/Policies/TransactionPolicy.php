<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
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
     * CRITICAL: Prevents IDOR - user can only view transactions from their own business.
     */
    public function view(User $user, Transaction $transaction): bool
    {
        return $user->business_id === $transaction->business_id;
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
     * CRITICAL: Prevents IDOR - user can only update transactions from their own business.
     */
    public function update(User $user, Transaction $transaction): bool
    {
        return $user->business_id === $transaction->business_id;
    }

    /**
     * Determine whether the user can delete the model.
     * CRITICAL: Prevents IDOR - user can only delete transactions from their own business.
     */
    public function delete(User $user, Transaction $transaction): bool
    {
        return $user->business_id === $transaction->business_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Transaction $transaction): bool
    {
        return $user->business_id === $transaction->business_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Transaction $transaction): bool
    {
        return $user->business_id === $transaction->business_id;
    }
}
