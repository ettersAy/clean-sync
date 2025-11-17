<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Allow access to subscription-related routes even with expired subscription
        $allowedRoutes = [
            'auth/user',
            'auth/logout',
            'plans',
            'users/*/subscribe',
        ];

        $currentPath = $request->path();
        
        // Remove /api prefix if present for route matching
        if (str_starts_with($currentPath, 'api/')) {
            $currentPath = substr($currentPath, 4);
        }

        // Check if current route is in allowed list
        $isAllowedRoute = false;
        foreach ($allowedRoutes as $allowedRoute) {
            if (fnmatch($allowedRoute, $currentPath)) {
                $isAllowedRoute = true;
                break;
            }
        }

        // If route is not in allowed list and user doesn't have active subscription, block access
        if (!$isAllowedRoute && !$user->hasActiveSubscription()) {
            return response()->json([
                'message' => 'Subscription expired. Please renew your plan to access this feature.',
            ], 403);
        }

        return $next($request);
    }
}
