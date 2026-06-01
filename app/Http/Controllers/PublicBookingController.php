<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;
use App\Mail\GuestBookingNotificationBrevo;
use App\Services\BrevoService;
use App\Http\Requests\PublicBookingRequest;
use App\Http\Requests\EventInquiryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class PublicBookingController extends Controller
{
    public function showBookingForm()
    {
        $rooms = Room::whereIn('status', ['available'])->orderBy('room_number')->get();
        $roomTypes = Room::select('room_type')->distinct()->pluck('room_type');
        $guests = \App\Models\Guest::select('id', 'first_name', 'last_name', 'email', 'phone')
            ->orderBy('first_name')->get();
        $services = \App\Models\Catalog::services()->active()->ordered()->get()->groupBy('category');
        // Chargeable amenity extras shown in booking form
        $amenities = \App\Models\Catalog::amenities()->active()->ordered()->chargeable()->get();
        return view('public.book-room', compact('rooms', 'roomTypes', 'guests', 'services', 'amenities'));
    }

    public function store(PublicBookingRequest $request)
    {
        $validated = $request->validated();
        $roomType  = $validated['room_type'];
        $isFunctionHall = stripos($roomType, 'function hall') !== false;

        if ($isFunctionHall && $validated['check_in'] !== $validated['check_out']) {
            return back()->withErrors([
                'check_out' => 'Function Hall bookings must be for a single date only.'
            ])->withInput();
        }

        try {
            return \DB::transaction(function () use ($validated, $request, $roomType, $isFunctionHall) {
                // Get the standard rate for this room type (use the lowest available rate)
                $sampleRoom = Room::where('room_type', $roomType)
                    ->whereIn('status', ['available'])
                    ->orderBy('rate_per_night')
                    ->first();

                if (!$sampleRoom) {
                    return back()->withErrors(['room_type' => 'No rooms of this type are currently available.'])->withInput();
                }

                $ratePerNight = $sampleRoom->rate_per_night;
                $checkInTime  = '14:00';
                $checkOutTime = '12:00';
                $fullName     = $validated['first_name'] . ' ' . $validated['last_name'];
                $defaultPassword = config('guest.default_password', 'guest123');

                // Upsert guest
                $guest = \App\Models\Guest::where('email', $validated['email'])->first();
                if (!$guest) {
                    $guest = \App\Models\Guest::create([
                        'first_name' => $validated['first_name'],
                        'last_name'  => $validated['last_name'],
                        'email'      => $validated['email'],
                        'phone'      => $validated['phone'],
                        'password'   => Hash::make($defaultPassword),
                        'guest_type' => 'regular',
                    ]);
                    $isNewGuest = true;
                } else {
                    $guest->update([
                        'first_name' => $validated['first_name'],
                        'last_name'  => $validated['last_name'],
                        'phone'      => $validated['phone'],
                    ]);
                    $isNewGuest = false;
                }

                // Calculate cost
                $checkIn  = Carbon::parse($validated['check_in']);
                $checkOut = Carbon::parse($validated['check_out']);
                $nights   = max(1, $checkIn->diffInDays($checkOut));
                $roomCharges = $nights * $ratePerNight;
                $tax         = round($roomCharges * (12 / 112), 2);

                // Add-on services & amenity extras — auto-approved, front desk can deny
                $serviceCharges = 0;
                $serviceLines   = [];
                $serviceRequestsToCreate = [];

                // Services (Room Service, Laundry, etc.)
                foreach ($request->input('services', []) as $svcInput) {
                    $svcId  = $svcInput['id'] ?? null;
                    $svcQty = max(1, (int)($svcInput['qty'] ?? 1));
                    if ($svcId) {
                        $svc = \App\Models\Catalog::find($svcId);
                        if ($svc) {
                            $lineTotal       = round($svc->price * $svcQty, 2);
                            $serviceCharges += $lineTotal;
                            $serviceLines[]  = ['description' => $svc->name . ($svcQty > 1 ? ' x'.$svcQty : ''), 'amount' => $lineTotal, 'category' => 'service'];
                            $serviceRequestsToCreate[] = [
                                'type'        => 'service',
                                'service_id'  => $svc->id,
                                'name'        => $svc->name,
                                'category'    => $svc->category,
                                'description' => $svc->name . ($svcQty > 1 ? ' x'.$svcQty : ''),
                                'amount'      => $lineTotal,
                            ];
                        }
                    }
                }

                // Amenity extras (Extra Bed, Extra Pillow, etc.)
                foreach ($request->input('amenities', []) as $amInput) {
                    $amId  = $amInput['id'] ?? null;
                    $amQty = max(1, (int)($amInput['qty'] ?? 1));
                    if ($amId) {
                        $am = \App\Models\Catalog::find($amId);
                        if ($am && $am->price > 0) {
                            $lineTotal       = round($am->price * $amQty, 2);
                            $serviceCharges += $lineTotal;
                            $serviceLines[]  = ['description' => $am->name . ($amQty > 1 ? ' x'.$amQty : ''), 'amount' => $lineTotal, 'category' => 'amenity'];
                            $serviceRequestsToCreate[] = [
                                'type'        => 'amenity',
                                'service_id'  => null,
                                'name'        => $am->name,
                                'category'    => 'amenities',
                                'description' => $am->name . ($amQty > 1 ? ' x'.$amQty : ''),
                                'amount'      => $lineTotal,
                            ];
                        }
                    }
                }

                $totalCost  = $roomCharges + $serviceCharges;
                $minimumDue = round($totalCost * 0.20, 2);

                $staffIsLoggedIn = Auth::guard('web')->check();
                if (!$staffIsLoggedIn) {
                    Auth::guard('guest')->login($guest);
                }

                // Create booking — no specific room assigned yet
                $booking = Booking::create([
                    'guest_id'       => $guest->id,
                    'guest_name'     => $fullName,
                    'room_number'    => null,          // unassigned until front desk plots it
                    'room_type'      => $roomType,
                    'check_in'       => $validated['check_in'],
                    'check_in_time'  => $checkInTime,
                    'check_out'      => $validated['check_out'],
                    'check_out_time' => $checkOutTime,
                    'status'         => 'pending',
                    'room_rate'      => $ratePerNight,
                    'notes'          => $validated['special_requests'] ?? null,
                    'booking_source' => 'online',
                ]);

                $bill = Bill::create([
                    'booking_id'         => $booking->id,
                    'guest_id'           => $guest->id,
                    'room_charges'       => $roomCharges,
                    'additional_charges' => $serviceCharges,
                    'tax'                => $tax,
                    'total_amount'       => $totalCost,
                    'paid_amount'        => 0,
                    'payment_status'     => 'unpaid',
                    'charges'            => [
                        ['description' => ucwords(str_replace('_', ' ', $roomType)) . ' (' . $nights . ' night' . ($nights != 1 ? 's' : '') . ')', 'amount' => $roomCharges, 'category' => 'room'],
                    ],
                ]);

                // Auto-create service requests as approved — front desk can deny to remove from bill
                foreach ($serviceRequestsToCreate as $sr) {
                    \App\Models\ServiceRequest::create([
                        'booking_id'         => $booking->id,
                        'service_id'         => $sr['service_id'],
                        'created_by_user_id' => null,
                        'service_type'       => $sr['category'],
                        'description'        => $sr['description'],
                        'amount'             => $sr['amount'],
                        'status'             => 'approved',
                    ]);
                }

                // Build bill charges from service_requests — single source of truth, no duplication
                if (!empty($serviceRequestsToCreate)) {
                    $approvedRequests = \App\Models\ServiceRequest::where('booking_id', $booking->id)
                        ->whereIn('status', ['approved', 'completed'])->get();
                    $extraCharges = collect($bill->charges ?? [])
                        ->filter(fn($c) => ($c['category'] ?? '') === 'room')->values()->toArray();
                    foreach ($approvedRequests as $sr) {
                        $extraCharges[] = [
                            'description'        => $sr->description,
                            'amount'             => (float) $sr->amount,
                            'category'           => in_array($sr->service_type, ['amenity', 'extras']) ? 'amenity' : 'service',
                            'service_request_id' => $sr->id,
                        ];
                    }
                    $bill->update(['charges' => $extraCharges]);
                }

                \App\Models\ActivityLog::log(
                    'booking_created',
                    "Online booking created: {$fullName} — {$roomType} ({$nights} night(s)), unassigned"
                );

                $paymentUrl = URL::temporarySignedRoute('public.payment.show', now()->addDays(7), ['bill' => $bill->id]);

                try {
                    $booking = $booking->fresh(['guest']);
                    $bill    = $bill->fresh();

                    // Generate email verification token for new guests (included in the single email)
                    $verificationUrl = null;
                    if ($isNewGuest && !$guest->hasVerifiedEmail()) {
                        $token = \Illuminate\Support\Str::random(64);
                        $guest->update(['email_verification_token' => $token]);
                        $verificationUrl = route('guest.verify-email', $token);
                    }

                    // Build add-ons list for the email from the bill charges
                    $addOns = collect($bill->charges ?? [])
                        ->filter(fn($c) => in_array($c['category'] ?? '', ['service', 'amenity']))
                        ->values();

                    $htmlContent = view('emails.booking-payment-request', [
                        'booking'         => $booking,
                        'bill'            => $bill,
                        'guest'           => $guest,
                        'nights'          => $nights,
                        'minimumDue'      => $minimumDue,
                        'paymentUrl'      => $paymentUrl,
                        'isNewGuest'      => $isNewGuest,
                        'password'        => $isNewGuest ? $defaultPassword : null,
                        'verificationUrl' => $verificationUrl,
                        'addOns'          => $addOns,
                    ])->render();

                    (new BrevoService())->sendEmail(
                        $guest->email, $fullName,
                        'Booking Received — Complete Payment to Confirm | Casa Rafael',
                        $htmlContent
                    );
                } catch (\Exception $e) {
                    \Log::error('Failed to send booking email: ' . $e->getMessage());
                }

                $message = "Booking submitted! Please check your email ({$guest->email}) for payment instructions.";
                if ($isNewGuest) {
                    $message .= " Guest account created — password: {$defaultPassword}.";
                }

                if ($staffIsLoggedIn) {
                    return redirect()->route('dashboard')->with('success', $message);
                }

                return redirect()->route('public.payment.show', ['bill' => $bill->id])->with('success', $message);
            });
        } catch (\Exception $e) {
            \Log::error('Booking creation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Unable to complete booking. Please try again.'])->withInput();
        }
    }

    public function calculateCost(Request $request)
    {
        $request->validate([
            'room_number' => 'required|exists:rooms,room_number',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::where('room_number', $request->room_number)->first();
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        $totalCost = $nights * $room->rate_per_night;

        return response()->json([
            'nights' => $nights,
            'rate_per_night' => $room->rate_per_night,
            'total_cost' => $totalCost,
        ]);
    }

    public function searchGuests(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $guests = \App\Models\Guest::where(function ($query) use ($q) {
            $query->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%");
        })
        ->select('id', 'first_name', 'last_name', 'email', 'phone')
        ->orderBy('first_name')
        ->limit(10)
        ->get()
        ->map(fn($g) => [
            'id'         => $g->id,
            'full_name'  => $g->first_name . ' ' . $g->last_name,
            'first_name' => $g->first_name,
            'last_name'  => $g->last_name,
            'email'      => $g->email,
            'phone'      => $g->phone,
        ]);

        return response()->json($guests);
    }

    public function checkEventAvailability(Request $request)
    {
        $request->validate(['event_date' => 'required|date|after_or_equal:today']);

        $date = $request->event_date;

        $halls = Room::where('room_type', 'like', '%function%')
            ->whereIn('status', ['available'])
            ->get()
            ->filter(function ($r) use ($date) {
                // For same-day events, check no active booking exists on that date
                return !\App\Models\Booking::where('room_number', $r->room_number)
                    ->whereNotIn('status', ['cancelled', 'checked_out'])
                    ->whereDate('check_in', $date)
                    ->exists();
            })
            ->values();

        if ($halls->isEmpty()) {
            return response()->json(['available' => false]);
        }

        $hall = $halls->first();
        return response()->json([
            'available'   => true,
            'room_number' => $hall->room_number,
            'name'        => 'Function Hall — Room ' . $hall->room_number,
            'capacity'    => $hall->capacity,
            'rate'        => (float) $hall->rate_per_night,
            'image'       => $hall->image ? \Storage::url($hall->image) : null,
        ]);
    }

    public function eventInquiry(EventInquiryRequest $request)
    {
        $validated = $request->validated();

        // Find an available function hall for the requested date
        $functionHalls = Room::where('room_type', 'like', '%function%')
            ->whereIn('status', ['available'])
            ->get()
            ->filter(fn($r) => $r->isAvailableForDates($validated['event_date'], $validated['event_date']));

        if ($functionHalls->isEmpty()) {
            return back()->withErrors([
                'event_date' => 'Sorry, no function hall is available on that date. Please choose another date.',
            ])->withInput();
        }

        $hall = $functionHalls->first();

        // Split name into first/last
        $nameParts = explode(' ', trim($validated['name']), 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? $nameParts[0];

        try {
            return \DB::transaction(function () use ($validated, $hall, $firstName, $lastName) {
                $hall = Room::where('room_number', $hall->room_number)->lockForUpdate()->first();

                if (!$hall->isAvailableForDates($validated['event_date'], $validated['event_date'])) {
                    return back()->withErrors([
                        'event_date' => 'Sorry, the function hall was just booked. Please try another date.',
                    ])->withInput();
                }

                $guest = \App\Models\Guest::where('email', $validated['email'])->first();
                $isNewGuest = false;

                if (!$guest) {
                    $guest = \App\Models\Guest::create([
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                        'email'      => $validated['email'],
                        'phone'      => $validated['phone'],
                        'password'   => Hash::make(config('guest.default_password', 'guest123')),
                        'guest_type' => 'regular',
                    ]);
                    $isNewGuest = true;
                } else {
                    $guest->update(['first_name' => $firstName, 'last_name' => $lastName, 'phone' => $validated['phone']]);
                }

                $notes = 'Event Type: ' . $validated['event_type'] . ' | Expected Guests: ' . $validated['guests'];
                if (!empty($validated['message'])) {
                    $notes .= ' | Notes: ' . $validated['message'];
                }

                $booking = Booking::create([
                    'guest_id'       => $guest->id,
                    'guest_name'     => $firstName . ' ' . $lastName,
                    'room_number'    => $hall->room_number,
                    'room_type'      => $hall->room_type,
                    'check_in'       => $validated['event_date'],
                    'check_in_time'  => '08:00',
                    'check_out'      => $validated['event_date'],
                    'check_out_time' => '22:00',
                    'status'         => 'pending',
                    'room_rate'      => $hall->rate_per_night,
                    'notes'          => $notes,
                    'booking_source' => 'online',
                ]);

                $tax   = round($hall->rate_per_night * (12 / 112), 2);
                $total = $hall->rate_per_night;
                $minimumDue = round($total * 0.20, 2);

                $bill = Bill::create([
                    'booking_id'         => $booking->id,
                    'guest_id'           => $guest->id,
                    'room_charges'       => $total,
                    'additional_charges' => 0,
                    'tax'                => $tax,
                    'total_amount'       => $total,
                    'paid_amount'        => 0,
                    'payment_status'     => 'unpaid',
                    'charges'            => [
                        ['description' => 'Function Hall — ' . $validated['event_type'] . ' (' . Carbon::parse($validated['event_date'])->format('M j, Y') . ')', 'amount' => $total, 'category' => 'room'],
                    ],
                ]);

                if (!Auth::guard('web')->check()) {
                    Auth::guard('guest')->login($guest);
                }

                $payUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                    'public.payment.show', now()->addDays(7), ['bill' => $bill->id]
                );

                // Send booking confirmation + payment link email
                try {
                    $defaultPassword = config('guest.default_password', 'guest123');
                    $verificationUrl = null;
                    if ($isNewGuest && !$guest->hasVerifiedEmail()) {
                        $token = \Illuminate\Support\Str::random(64);
                        $guest->update(['email_verification_token' => $token]);
                        $verificationUrl = route('guest.verify-email', $token);
                    }

                    $nights = 1;
                    $addOns = collect();

                    $htmlContent = view('emails.booking-payment-request', [
                        'booking'         => $booking->fresh(['guest']),
                        'bill'            => $bill->fresh(),
                        'guest'           => $guest,
                        'nights'          => $nights,
                        'minimumDue'      => $minimumDue,
                        'paymentUrl'      => $payUrl,
                        'isNewGuest'      => $isNewGuest,
                        'password'        => $isNewGuest ? $defaultPassword : null,
                        'verificationUrl' => $verificationUrl,
                        'addOns'          => $addOns,
                    ])->render();

                    (new \App\Services\BrevoService())->sendEmail(
                        $guest->email,
                        $firstName . ' ' . $lastName,
                        'Function Hall Booking Received — Complete Payment to Confirm | Casa Rafael',
                        $htmlContent
                    );
                } catch (\Exception $e) {
                    \Log::error('Event booking email failed: ' . $e->getMessage());
                }

                \App\Models\ActivityLog::log(
                    'event_booking_created',
                    "Function hall booking created: {$firstName} {$lastName} — {$validated['event_type']} on " . Carbon::parse($validated['event_date'])->format('M j, Y')
                );

                return redirect($payUrl)->with('event_success', 'Function hall booked! Please check your email for payment instructions.');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Event booking failed: ' . $e->getMessage());
            return back()->with('event_error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_type' => 'nullable|string',
        ]);

        $checkInTime  = '14:00';
        $checkOutTime = '12:00';

        $query = Room::whereIn('status', ['available'])
            ->where('room_type', 'not like', '%function%'); // Function Hall is booked via Book an Event tab
        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        $rooms = $query->orderBy('room_number')->get();

        $available = $rooms->filter(function ($room) use ($request, $checkInTime, $checkOutTime) {
            return $room->isAvailableForDates(
                $request->check_in,
                $request->check_out,
                $checkInTime,
                $checkOutTime
            );
        })->values();

        $isFunctionHall = $request->filled('room_type') &&
            stripos($request->room_type, 'function hall') !== false;

        return response()->json([
            'available' => $available->map(fn($r) => [
                'room_number' => $r->room_number,
                'room_type'   => $r->room_type,
                'capacity'    => $r->capacity,
                'rate'        => (float) $r->rate_per_night,
                'floor'       => $r->floor,
                'description' => $r->description,
                'amenities'   => $r->getAmenities()->map(fn($a) => ['name' => $a->name, 'icon' => $a->icon]),
                'image'       => $r->image ? \Storage::url($r->image) : null,
            ]),
            'is_function_hall' => $isFunctionHall,
            'check_in'  => $request->check_in,
            'check_out' => $request->check_out,
        ]);
    }
}
