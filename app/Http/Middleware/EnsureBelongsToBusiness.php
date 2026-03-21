<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Middleware to ensure user belongs to a business and has authorization.
 * 
 * This middleware:
 * 1. Verifies user is authenticated and has a business_id
 * 2. Optionally checks policy authorization for specific models
 * 
 * Usage in routes:
 * - Basic: ->middleware('business')
 * - With policy: ->middleware('business:App\Models\Product,viewAny')
 */
class EnsureBelongsToBusiness
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string|null  $modelClass  The model class to check policy against
     * @param  string|null  $ability     The ability to check (view, update, delete, etc.)
     */
    public function handle(Request $request, Closure $next, ?string $modelClass = null, ?string $ability = null): Response
    {
        // Ensure user is authenticated and has a business
        if (!Auth::check() || !Auth::user()->business_id) {
            return redirect()->route('login')
                ->with('error', 'You must be associated with a business to access this feature.');
        }

        // If model and ability are provided, check policy authorization
        if ($modelClass && $ability) {
            // For "viewAny" or "create", no model instance needed
            if ($ability === 'viewAny' || $ability === 'create') {
                if (!Gate::allows($ability, $modelClass)) {
                    throw new AccessDeniedHttpException('You are not authorized to perform this action.');
                }
            } else {
                // For other abilities, we need the model instance from route
                $routeParameter = $this->getModelFromRoute($request, $modelClass);
                
                if ($routeParameter) {
                    if (!Gate::allows($ability, $routeParameter)) {
                        throw new AccessDeniedHttpException('You are not authorized to access this resource.');
                    }
                }
            }
        }

        return $next($request);
    }

    /**
     * Get the model instance from the route parameter.
     */
    private function getModelFromRoute(Request $request, string $modelClass): ?object
    {
        // Try to get model from route binding
        $route = $request->route();
        if (!$route) {
            return null;
        }

        // Get all route parameters
        $parameters = $route->parameters();
        
        foreach ($parameters as $parameter) {
            if ($parameter instanceof $modelClass) {
                return $parameter;
            }
        }

        return null;
    }
}
