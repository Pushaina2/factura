<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade for authentication checks
use Symfony\Component\HttpFoundation\Response; // Import Response for type hinting

class RolMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware checks if the authenticated user has a specific role.
     * If the user is not authenticated or their role does not match the required role,
     * it aborts the request with a 403 Forbidden error.
     *
     * @param  \Illuminate\Http\Request  $request  The incoming HTTP request.
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next  The next middleware in the request pipeline.
     * @param  string  $rol  The required role (e.g., 'admin', 'lavador') to access the route.
     * @return \Symfony\Component\HttpFoundation\Response  The response from the next middleware or an abort response.
     */
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        // Check if a user is currently authenticated.
        // If not authenticated, Auth::user() would return null, preventing further checks.
        if (Auth::check()) {
            // Get the authenticated user.
            $user = Auth::user();

            // Check if the user's 'rol' attribute matches the required role.
            if ($user->rol === $rol) {
                // If the user has the required role, allow the request to proceed.
                return $next($request);
            }
        }

        // If the user is not authenticated, or if they are authenticated but
        // their role does not match the required role, abort the request
        // with a 403 Forbidden HTTP status code and a custom message.
        abort(403, 'No tienes permiso para acceder a esta sección.');
    }
}
