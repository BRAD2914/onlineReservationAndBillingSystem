<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $guest = auth()->guard('guest')->user();
        
        return view('guest.profile.index', compact('guest'));
    }

    public function edit()
    {
        $guest = auth()->guard('guest')->user();
        
        return view('guest.profile.edit', compact('guest'));
    }

    public function update(Request $request)
    {
        $guest = auth()->guard('guest')->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:guests,email,' . $guest->id,
            'phone'      => 'required|string|max:20',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'country'    => 'nullable|string|max:100',
        ]);

        $guest->update($validated);

        \App\Models\ActivityLog::log(
            'profile_updated',
            "Guest profile updated: {$guest->first_name} {$guest->last_name}"
        );

        return redirect()->route('guest.profile.index')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $guest = auth()->guard('guest')->user();

        if (!Hash::check($validated['current_password'], $guest->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $guest->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        \App\Models\ActivityLog::log(
            'password_changed',
            "Password changed for guest: {$guest->first_name} {$guest->last_name}"
        );

        return back()->with('success', 'Password changed successfully!');
    }
}
