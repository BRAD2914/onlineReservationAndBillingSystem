<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated on either guard
        $webAuth = auth()->guard('web')->check();
        $guestAuth = auth()->guard('guest')->check();
        
        if (!$webAuth && !$guestAuth) {
            return redirect('login');
        }

        // Get the authenticated user from the appropriate guard
        if ($webAuth) {
            $user = auth()->guard('web')->user();
            $userRole = $user->role;
        } else {
            // Guest users have 'guest' role
            $userRole = 'guest';
        }

        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
