<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $guest = auth()->guard('guest')->user();
        
        if (!$guest) {
            return redirect()->route('guest.login');
        }
        
        if (!$guest->hasVerifiedEmail()) {
            return redirect()->route('guest.verification.notice');
        }
        
        return $next($request);
    }
}
