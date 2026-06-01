<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MultiGuardAuth
{
    // check if user is authenticated on either guard before letting them through
    public function handle(Request $request, Closure $next): Response
    {
        $webAuth   = auth()->guard('web')->check();
        $guestAuth = auth()->guard('guest')->check();

        if (!$webAuth && !$guestAuth) {
            // send guests to guest login, everyone else to main login
            if ($request->is('my-*') || $request->is('guest/*') || $request->is('profile') || $request->is('checkout*')) {
                return redirect()->route('guest.login');
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}
