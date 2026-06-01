<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        $guests = $query->latest()->paginate(15)->withQueryString();
        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'nullable|email|unique:guests,email',
            'phone'      => 'required|string|max:50',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:100',
            'state'      => 'nullable|string|max:100',
            'country'    => 'nullable|string|max:100',
            'zip_code'   => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'id_type'    => 'nullable|string|max:100',
            'id_number'  => 'nullable|string|max:100',
            'nationality'=> 'nullable|string|max:100',
            'guest_type' => 'required|in:regular,vip,corporate',
            'preferences'=> 'nullable|string',
            'notes'      => 'nullable|string',
        ]);

        // Set a default password on the Guest record so they can log in via the guest guard
        if (!empty($validated['email'])) {
            $defaultPassword = config('guest.default_password', 'guest123');
            $validated['password'] = Hash::make($defaultPassword);
        }

        $guest = Guest::create($validated);

        if (!empty($validated['email'])) {
            $fullName = $guest->full_name;

            \App\Models\ActivityLog::log(
                'guest_account_created',
                "Guest account created for: {$fullName} (Email: {$guest->email})"
            );

            // return json for ajax requests (e.g. quick add from booking form)
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'guest'   => [
                        'id'        => $guest->id,
                        'full_name' => $guest->full_name,
                        'email'     => $guest->email,
                        'phone'     => $guest->phone,
                    ]
                ]);
            }

            return redirect()->route('guests.index')->with('success',
                "Guest profile created successfully! Login credentials - Email: {$guest->email}, Password: " . config('guest.default_password', 'guest123')
            );
        }

        // return json for ajax requests with no email
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'guest'   => [
                    'id'        => $guest->id,
                    'full_name' => $guest->full_name,
                    'email'     => $guest->email,
                    'phone'     => $guest->phone,
                ]
            ]);
        }

        return redirect()->route('guests.index')->with('success',
            'Guest profile created successfully! (No email provided - login account not created)'
        );
    }

    public function show(Guest $guest)
    {
        $bookings = Booking::where('guest_id', $guest->id)
            ->with('bill')
            ->latest()
            ->get();

        return view('guests.show', compact('guest', 'bookings'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:guests,email,' . $guest->id,
            'phone' => 'required|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'id_type' => 'nullable|string|max:100',
            'id_number' => 'nullable|string|max:100',
            'nationality' => 'nullable|string|max:100',
            'guest_type' => 'required|in:regular,vip,corporate',
            'preferences' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index')->with('success', 'Guest profile updated successfully');
    }

    public function destroy(Guest $guest)
    {
        // Only admins can delete guests
        if (!in_array(auth()->user()->role, ['admin', 'system_admin'])) {
            return redirect()->route('guests.index')->with('error', 'Only administrators can delete guest profiles.');
        }

        $guestName = $guest->full_name;
        $guest->delete();

        \App\Models\ActivityLog::log(
            'guest_deleted',
            "Guest profile deleted: {$guestName}"
        );

        return redirect()->route('guests.index')->with('success', 'Guest profile deleted successfully');
    }

    public function folio(Guest $guest)
    {
        $bookings = Booking::where('guest_id', $guest->id)
            ->with(['bill'])
            ->latest()
            ->get();
        
        $totalBookings = $bookings->count();

        $totalSpent = $bookings->sum(fn($b) => $b->bill ? (float) $b->bill->total_amount : 0);

        // Sum actual paid_amount across all bills (handles partial payments correctly)
        $totalPaid = $bookings->sum(fn($b) => $b->bill ? (float) $b->bill->paid_amount : 0);

        // Outstanding = sum of remaining balances per bill
        $totalUnpaid = $bookings->sum(fn($b) => $b->bill
            ? max(0, (float) $b->bill->total_amount - (float) $b->bill->paid_amount)
            : 0
        );

        return view('guests.folio', compact('guest', 'bookings', 'totalBookings', 'totalSpent', 'totalPaid', 'totalUnpaid'));
    }

    public function guestUsers(Request $request)
    {
        // Only admins can access user account management
        if (!in_array(auth()->user()->role, ['admin', 'system_admin'])) {
            return redirect()->route('guests.index')->with('error', 'Only administrators can manage user accounts.');
        }

        $query = User::where('role', 'guest');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $guestUsers = $query->latest()->paginate(15)->withQueryString();
        
        return view('guests.users', compact('guestUsers'));
    }

    public function updateCredentials(Request $request, User $user)
    {
        // Only admins can update user credentials
        if (!in_array(auth()->user()->role, ['admin', 'system_admin'])) {
            return redirect()->route('guests.index')->with('error', 'Only administrators can update user credentials.');
        }

        if ($user->role !== 'guest') {
            return redirect()->back()->with('error', 'Can only update guest user credentials');
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['phone'])) {
            $user->phone = $validated['phone'];
        }
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();

        \App\Models\ActivityLog::log(
            'guest_credentials_updated',
            "Guest user credentials updated for: {$user->name} (Email: {$user->email})" . 
            (!empty($validated['password']) ? " - Password changed" : "")
        );

        return redirect()->route('guests.users')->with('success', 
            'Guest user credentials updated successfully' . 
            (!empty($validated['password']) ? ". New password: {$validated['password']}" : "")
        );
    }

    public function deleteUser(User $user)
    {
        // Only admins can delete guest users
        if (!in_array(auth()->user()->role, ['admin', 'system_admin'])) {
            return redirect()->route('guests.users')->with('error', 'Only administrators can delete guest user accounts.');
        }

        if ($user->role !== 'guest') {
            return redirect()->back()->with('error', 'Can only delete guest user accounts');
        }

        $userName = $user->name;
        $user->delete();

        \App\Models\ActivityLog::log(
            'guest_user_deleted',
            "Guest user account deleted: {$userName}"
        );

        return redirect()->route('guests.users')->with('success', 'Guest user account deleted successfully');
    }
}
