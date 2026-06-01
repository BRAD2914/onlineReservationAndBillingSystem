<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Check which guard is authenticated
        if (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            
            if ($user->isSystemAdmin()) {
                return $this->sysAdminDashboard($request);
            } elseif ($user->isAdmin()) {
                return $this->adminDashboard($request);
            } elseif ($user->isFrontDesk()) {
                return $this->frontDeskDashboard($request);
            }
        } elseif (auth()->guard('guest')->check()) {
            return $this->guestDashboard($request);
        }
        
        return redirect('login');
    }

    private function sysAdminDashboard(Request $request)
    {
        // User Statistics
        $totalUsers = \App\Models\User::count();
        $systemAdmins = \App\Models\User::where('role', 'system_admin')->count();
        $admins = \App\Models\User::where('role', 'admin')->count();
        $frontDeskStaff = \App\Models\User::where('role', 'front_desk')->count();
        $totalGuests = \App\Models\Guest::count();
        
        // Recent Users
        $recentUsers = \App\Models\User::latest()->take(10)->get();
        $users = \App\Models\User::latest()->get();
        
        // Business Metrics — use paid_amount vs total_amount, not stale payment_status
        $totalRevenue   = Bill::whereRaw('paid_amount >= total_amount AND total_amount > 0')->sum('paid_amount');
        $partialRevenue = Bill::whereRaw('paid_amount > 0 AND paid_amount < total_amount')->sum('paid_amount');
        $totalCollected = $totalRevenue + $partialRevenue;
        
        // Booking Statistics
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $checkedInBookings = Booking::where('status', 'checked_in')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();
        
        // Occupancy Statistics
        $totalRooms = \App\Models\Room::count();
        $occupiedRooms = Booking::where('status', 'checked_in')->distinct('room_number')->count('room_number');
        $occupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;
        
        return view('dashboards.sysadmin', compact(
            'totalUsers',
            'systemAdmins',
            'admins',
            'frontDeskStaff',
            'totalGuests',
            'recentUsers',
            'users',
            'totalCollected',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'checkedInBookings',
            'cancelledBookings',
            'totalRooms',
            'occupiedRooms',
            'occupancyRate'
        ));
    }

    private function adminDashboard(Request $request)
    {
        $query = Booking::with('createdByUser', 'guest', 'bill');
        
        // Apply date filters
        if ($request->filled('date_from')) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('check_in', '<=', $request->date_to);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $bookings = $query->latest()->get();
        
        // Revenue Statistics - Apply date filters
        $revenueQuery = Bill::query();
        if ($request->filled('date_from') || $request->filled('date_to')) {
            $revenueQuery->whereHas('booking', function($q) use ($request) {
                if ($request->filled('date_from')) {
                    $q->whereDate('check_in', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $q->whereDate('check_in', '<=', $request->date_to);
                }
            });
        }
        
        $totalRevenue   = (clone $revenueQuery)->whereRaw('paid_amount >= total_amount AND total_amount > 0')->sum('paid_amount');
        $partialRevenue = (clone $revenueQuery)->whereRaw('paid_amount > 0 AND paid_amount < total_amount')->sum('paid_amount');
        $totalCollected = $totalRevenue + $partialRevenue;
        $pendingRevenue = (clone $revenueQuery)->whereRaw('paid_amount < total_amount')->sum('total_amount') - $partialRevenue;

        // Bill counts by payment status
        $paidBills   = (clone $revenueQuery)->whereRaw('paid_amount >= total_amount AND total_amount > 0')->count();
        $unpaidBills = (clone $revenueQuery)->whereRaw('paid_amount < total_amount')->count();
        
        // Booking Statistics
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $checkedInBookings = Booking::where('status', 'checked_in')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();
        
        // Today's Statistics
        $todayCheckIns = Booking::whereDate('check_in', today())->count();
        $todayCheckOuts = Booking::whereDate('check_out', today())->count();
        
        // Today's Revenue - Use custom date range or default to today
        // Shows revenue based on when payments were made/verified
        $todayRevenueQuery = Bill::query()->whereRaw('paid_amount > 0');
        
        // Check for custom date range
        if ($request->filled('day_from') && $request->filled('day_to')) {
            // Filter by payment date (verified_at or updated_at for paid bills)
            $todayRevenueQuery->where(function($q) use ($request) {
                $q->where(function($subQ) use ($request) {
                    // Bills with verification date in the range
                    $subQ->whereNotNull('verified_at')
                         ->whereDate('verified_at', '>=', $request->day_from)
                         ->whereDate('verified_at', '<=', $request->day_to);
                })->orWhere(function($subQ) use ($request) {
                    // Bills without verification, use updated_at
                    $subQ->whereNull('verified_at')
                         ->whereDate('updated_at', '>=', $request->day_from)
                         ->whereDate('updated_at', '<=', $request->day_to);
                });
            });
        } else {
            // Default to today's payments
            $todayRevenueQuery->where(function($q) {
                $q->where(function($subQ) {
                    // Bills with verification date today
                    $subQ->whereNotNull('verified_at')
                         ->whereDate('verified_at', today());
                })->orWhere(function($subQ) {
                    // Bills without verification, use updated_at
                    $subQ->whereNull('verified_at')
                         ->whereDate('updated_at', today());
                });
            });
        }
        $todayRevenue = $todayRevenueQuery->sum('paid_amount');
        
        // Occupancy Statistics
        $totalRooms = \App\Models\Room::count();
        $occupiedRooms = Booking::where('status', 'checked_in')->distinct('room_number')->count('room_number');
        $occupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;
        
        // This Month Statistics - Use custom month/year or default to this month
        $monthlyQuery = Bill::query()->whereRaw('paid_amount > 0');
        
        // Check for custom month/year selection
        if ($request->filled('custom_month') && $request->filled('custom_year')) {
            // Use a more flexible date filter that checks both verified_at and updated_at
            $monthlyQuery->where(function($q) use ($request) {
                $q->where(function($subQ) use ($request) {
                    // Bills with verification date in the selected month
                    $subQ->whereNotNull('verified_at')
                         ->whereMonth('verified_at', $request->custom_month)
                         ->whereYear('verified_at', $request->custom_year);
                })->orWhere(function($subQ) use ($request) {
                    // Bills without verification, use updated_at
                    $subQ->whereNull('verified_at')
                         ->whereMonth('updated_at', $request->custom_month)
                         ->whereYear('updated_at', $request->custom_year);
                });
            });
        } else {
            // Default to current month
            $monthlyQuery->where(function($q) {
                $q->where(function($subQ) {
                    // Bills with verification date in current month
                    $subQ->whereNotNull('verified_at')
                         ->whereMonth('verified_at', now()->month)
                         ->whereYear('verified_at', now()->year);
                })->orWhere(function($subQ) {
                    // Bills without verification, use updated_at
                    $subQ->whereNull('verified_at')
                         ->whereMonth('updated_at', now()->month)
                         ->whereYear('updated_at', now()->year);
                });
            });
        }
        $monthlyRevenue = $monthlyQuery->sum('paid_amount');
        
        $monthlyBookingsQuery = Booking::query();
        if ($request->filled('custom_month') && $request->filled('custom_year')) {
            $monthlyBookingsQuery->whereMonth('check_in', $request->custom_month)
                ->whereYear('check_in', $request->custom_year);
        } else {
            // Default to current month
            $monthlyBookingsQuery->whereMonth('check_in', now()->month)
                ->whereYear('check_in', now()->year);
        }
        $monthlyBookings = $monthlyBookingsQuery->count();
        
        return view('dashboards.admin', compact(
            'bookings',
            'totalRevenue',
            'totalCollected',
            'pendingRevenue',
            'paidBills',
            'unpaidBills',
            'pendingBookings',
            'totalBookings',
            'confirmedBookings',
            'checkedInBookings',
            'cancelledBookings',
            'todayCheckIns',
            'todayCheckOuts',
            'todayRevenue',
            'totalRooms',
            'occupiedRooms',
            'occupancyRate',
            'monthlyRevenue',
            'monthlyBookings'
        ));
    }

    private function frontDeskDashboard(Request $request)
    {
        $query = Booking::with('createdByUser', 'guest', 'bill');

        if ($request->filled('date_from')) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('check_in', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings       = $query->latest()->get();
        $todayCheckIns  = Booking::whereDate('check_in', today())->get();
        $todayCheckOuts = Booking::whereDate('check_out', today())->get();

        // ── Shift detection — always auto from server time ────────────
        $hour = (int) now()->format('G');

        if ($hour >= 8 && $hour < 16) {
            $shiftLabel = 'Morning Shift (8:00 AM – 4:00 PM)';
            $shiftStart = now()->setTime(8, 0, 0);
            $shiftEnd   = now()->setTime(15, 59, 59);
            $shiftColor = '#f59e0b';
            $shiftKey   = 'morning';
        } elseif ($hour >= 16) {
            $shiftLabel = 'Evening Shift (4:00 PM – 12:00 MN)';
            $shiftStart = now()->setTime(16, 0, 0);
            $shiftEnd   = now()->setTime(23, 59, 59);
            $shiftColor = '#3b82f6';
            $shiftKey   = 'evening';
        } else {
            $shiftLabel = 'Night Shift (12:00 MN – 8:00 AM)';
            $shiftStart = now()->startOfDay();
            $shiftEnd   = now()->setTime(7, 59, 59);
            $shiftColor = '#8b5cf6';
            $shiftKey   = 'night';
        }

        $shiftSRs = \App\Models\ServiceRequest::whereIn('status', ['approved', 'completed'])
            ->whereBetween('created_at', [$shiftStart, $shiftEnd])
            ->get();

        // Amenity types: 'amenity', 'amenities', 'extras' — service_type can vary
        $amenityTypes = ['amenity', 'amenities', 'extras'];
        $amenityRevenue = $shiftSRs->filter(fn($r) => in_array($r->service_type, $amenityTypes))->sum('amount');
        $serviceRevenue = $shiftSRs->filter(fn($r) => !in_array($r->service_type, $amenityTypes))->sum('amount');

        // ── Shift booking & revenue stats ─────────────────────────────
        $shiftBookings = Booking::with('guest', 'bill')
            ->whereBetween('created_at', [$shiftStart, $shiftEnd])
            ->latest()->get();

        // Bills created this shift only
        $shiftBills = Bill::with('booking.guest')
            ->whereBetween('created_at', [$shiftStart, $shiftEnd])
            ->latest()->get();

        // Outstanding balance from previous shifts today — shown as a carry-over alert, not in the bill list
        $carriedOverBills = Bill::with('booking.guest')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->where('created_at', '<', $shiftStart)
            ->whereDate('created_at', today())
            ->get();
        $carriedBalance = $carriedOverBills->sum(fn($b) => max(0, (float)$b->total_amount - (float)$b->paid_amount));
        $carriedCount   = $carriedOverBills->count();

        // Revenue = sum of payments verified within this shift window (across all bills)
        // Also build per-method breakdown
        // Use paid_amount (capped at total) as the source of truth — raw payment amounts can exceed the bill total
        $allBillsWithPayments = Bill::whereNotNull('payments')->get();

        $shiftRevenue = 0;
        $shiftPaymentBreakdown = [];

        foreach ($allBillsWithPayments as $bill) {
            $billTotal = (float) $bill->total_amount;
            $runningPaidBefore = 0; // track how much was already paid before this shift

            // First pass: sum verified payments BEFORE the shift window
            foreach ($bill->payments ?? [] as $p) {
                if (($p['status'] ?? '') !== 'verified') continue;
                $verifiedAt = $p['verified_at'] ?? null;
                if (!$verifiedAt) continue;
                if (\Carbon\Carbon::parse($verifiedAt)->lt($shiftStart)) {
                    $runningPaidBefore += (float) ($p['amount'] ?? 0);
                }
            }
            $runningPaidBefore = min($runningPaidBefore, $billTotal);

            // Second pass: sum verified payments WITHIN the shift, capped at remaining balance
            $remaining = max(0, $billTotal - $runningPaidBefore);
            foreach ($bill->payments ?? [] as $p) {
                if (($p['status'] ?? '') !== 'verified') continue;
                $verifiedAt = $p['verified_at'] ?? null;
                if (!$verifiedAt) continue;
                if (!\Carbon\Carbon::parse($verifiedAt)->between($shiftStart, $shiftEnd)) continue;

                $amount = min((float) ($p['amount'] ?? 0), $remaining);
                $remaining = max(0, $remaining - $amount);
                $method = ucwords(str_replace('_', ' ', $p['payment_method'] ?? 'Other'));
                $shiftRevenue += $amount;
                $shiftPaymentBreakdown[$method] = ($shiftPaymentBreakdown[$method] ?? 0) + $amount;
            }
        }

        arsort($shiftPaymentBreakdown);

        $settledCarriedBills = collect();
        foreach ($allBillsWithPayments as $bill) {
            // Bill must have been created before this shift
            if ($bill->created_at >= $shiftStart) continue;
            if (!$bill->created_at->isToday()) continue;

            // Check if any payment was verified during this shift
            $paidThisShift = collect($bill->payments ?? [])
                ->filter(function ($p) use ($shiftStart, $shiftEnd) {
                    if (($p['status'] ?? '') !== 'verified') return false;
                    $verifiedAt = $p['verified_at'] ?? null;
                    if (!$verifiedAt) return false;
                    return \Carbon\Carbon::parse($verifiedAt)->between($shiftStart, $shiftEnd);
                });

            if ($paidThisShift->isNotEmpty()) {
                $bill->shift_paid_amount = $paidThisShift->sum('amount');
                $bill->loadMissing('booking.guest');
                $settledCarriedBills->push($bill);
            }
        }

        // Today totals — capped at bill total to avoid counting overpayments
        $todayRevenue = $allBillsWithPayments->sum(function ($bill) {
            $billTotal = (float) $bill->total_amount;
            $total = 0;
            foreach ($bill->payments ?? [] as $p) {
                if (($p['status'] ?? '') !== 'verified') continue;
                if (empty($p['verified_at'])) continue;
                if (!\Carbon\Carbon::parse($p['verified_at'])->isToday()) continue;
                $total += (float) ($p['amount'] ?? 0);
            }
            return min($total, $billTotal);
        });
        $totalRevenue = Bill::sum('paid_amount');

        return view('dashboards.frontdesk', compact(
            'bookings', 'todayCheckIns', 'todayCheckOuts',
            'shiftLabel', 'shiftColor',
            'shiftStart', 'shiftEnd',
            'amenityRevenue', 'serviceRevenue',
            'shiftBookings', 'shiftBills', 'shiftRevenue', 'shiftPaymentBreakdown',
            'carriedBalance', 'carriedCount', 'carriedOverBills',
            'settledCarriedBills',
            'todayRevenue', 'totalRevenue'
        ));
    }

    private function guestDashboard(Request $request)
    {
        $guest = auth()->guard('guest')->user();
        $query = $guest->bookings()->with('bill');
        
        // Apply date filters
        if ($request->filled('date_from')) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('check_in', '<=', $request->date_to);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $bookings = $query->latest()->paginate(10)->withQueryString();
        
        return view('dashboards.guest', compact('bookings'));
    }
}
