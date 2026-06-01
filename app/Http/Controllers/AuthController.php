<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function showGuestLogin()
    {
        return redirect()->route('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 6 characters.',
        ]);

        // Try to authenticate as staff/admin first (users table)
        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();
            
            \App\Models\ActivityLog::log(
                'login',
                auth()->guard('web')->user()->name . ' logged in to the system'
            );
            
            return redirect()->intended('dashboard');
        }
        
        // If staff login fails, try guest authentication (guests table)
        if (Auth::guard('guest')->attempt($credentials)) {
            $request->session()->regenerate();
            
            $guest = auth()->guard('guest')->user();
            \App\Models\ActivityLog::log(
                'login',
                "Guest {$guest->first_name} {$guest->last_name} logged in to the system"
            );

            // Check if email is verified
            if (!$guest->hasVerifiedEmail()) {
                return redirect()->route('guest.verification.notice');
            }

            // Never use intended() for guests — it may replay a staff URL from a previous session
            $request->session()->forget('url.intended');
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'No account found with these credentials. Please check your email and password.',
        ])->onlyInput('email');
    }
    
    public function guestLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 6 characters.',
        ]);

        // Only try guest authentication (guests table)
        if (Auth::guard('guest')->attempt($credentials)) {
            $request->session()->regenerate();
            
            // Log login activity for guest
            $guest = auth()->guard('guest')->user();
            
            \App\Models\ActivityLog::log(
                'login',
                "Guest {$guest->first_name} {$guest->last_name} logged in to the system"
            );
            
            // Check if email is verified
            if (!$guest->hasVerifiedEmail()) {
                return redirect()->route('guest.verification.notice');
            }
            
            return redirect()->route('dashboard');
        }
        
        return back()->withErrors([
            'email' => 'No guest account found with these credentials. Please check your email and password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Determine which guard is active and log accordingly
        if (auth()->guard('web')->check()) {
            \App\Models\ActivityLog::log(
                'logout',
                auth()->user()->name . ' logged out from the system'
            );
            Auth::guard('web')->logout();
        } elseif (auth()->guard('guest')->check()) {
            $guest = auth()->guard('guest')->user();
            \App\Models\ActivityLog::log(
                'logout',
                "Guest {$guest->first_name} {$guest->last_name} logged out from the system"
            );
            Auth::guard('guest')->logout();
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
