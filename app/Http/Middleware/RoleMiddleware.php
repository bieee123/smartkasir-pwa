<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  $role  The required role (admin or cashier)
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this page.');
        }

        $user = auth()->user();

        // Check if user has the required role
        if ($user->role !== $role) {
            // If accessing admin route as cashier, return 403
            abort(403, 'Unauthorized action. This feature is only available for ' . ucfirst($role) . 's.');
        }

        return $next($request);
    }
}
