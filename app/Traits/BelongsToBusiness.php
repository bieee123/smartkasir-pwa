<?php

namespace App\Traits;

use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Trait to automatically scope models to the authenticated user's business.
 * Use this trait on all models that have a business_id column.
 *
 * This trait provides:
 * - Automatic query scoping by business_id (prevents cross-business data access)
 * - Automatic business_id assignment on create
 * - Safe handling for CLI/console commands
 */
trait BelongsToBusiness
{
    /**
     * Boot the trait and add global scope for business_id.
     */
    public static function bootBelongsToBusiness(): void
    {
        // Global scope to filter by business_id
        // Only applies when user is authenticated and has business_id
        static::addGlobalScope('business', function (Builder $builder) {
            $user = Auth::user();

            // Skip scope in CLI context or when user is not authenticated
            if (! $user || ! $user->business_id) {
                return;
            }

            $builder->where($builder->getModel()->getTable() . '.business_id', $user->business_id);
        });

        // Automatically set business_id when creating
        static::creating(function ($model) {
            $user = Auth::user();

            // Only auto-set in web context when user is authenticated
            if ($user && $user->business_id && ! $model->business_id) {
                $model->business_id = $user->business_id;
            }
        });

        // Prevent mass assignment of business_id from external input
        static::updating(function ($model) {
            $user = Auth::user();

            // Ensure business_id cannot be changed to another business
            if ($user && $user->business_id && $model->business_id) {
                if ($model->business_id != $user->business_id) {
                    throw new \RuntimeException('Cannot assign model to different business.');
                }
            }
        });
    }

    /**
     * Get the business that owns the model.
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Scope to get models without business filtering (for admin/internal use).
     * Use with caution!
     */
    public function scopeWithoutBusinessScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('business');
    }

    /**
     * Scope to get models for a specific business (for admin/internal use).
     */
    public function scopeForBusiness(Builder $query, int $businessId): Builder
    {
        return $query->withoutGlobalScope('business')->where('business_id', $businessId);
    }
}
