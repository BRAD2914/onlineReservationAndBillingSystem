<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // KPI summary cards
        $totalRevenue = Bill::sum('total_amount');
        $totalPaid    = Bill::whereRaw('paid_amount >= total_amount AND total_amount > 0')->sum('total_amount');
        $totalUnpaid  = Bill::whereRaw('paid_amount < total_amount')->sum('total_amount');
        $totalBookings = Booking::count();
        $totalRooms    = Room::count();
        $today = Carbon::today()->toDateString();
        $occupiedRooms = Booking::where('status', 'checked_in')
            ->where('check_in', '<=', $today)
            ->where('check_out', '>', $today)
            ->pluck('room_number')->unique()->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        // Year selector — default to current year
        $selectedYear = (int) $request->get('year', now()->year);
        $yearStart    = Carbon::create($selectedYear, 1, 1)->startOfDay();
        $yearEnd      = Carbon::create($selectedYear, 12, 31)->endOfDay();

        // Revenue & bookings for each month of the selected year
        $isPostgres = config('database.default') === 'pgsql';

        $monthlyRevenue = Bill::selectRaw($isPostgres
                ? "TO_CHAR(created_at, 'YYYY-MM') as month, SUM(total_amount) as total"
                : "DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total")
            ->whereBetween('created_at', [$yearStart, $yearEnd])
            ->groupBy('month')->orderBy('month')
            ->pluck('total', 'month');

        $monthlyBookings = Booking::selectRaw($isPostgres
                ? "TO_CHAR(created_at, 'YYYY-MM') as month, COUNT(*) as total"
                : "DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->whereBetween('created_at', [$yearStart, $yearEnd])
            ->groupBy('month')->orderBy('month')
            ->pluck('total', 'month');

        // Build all 12 months for the selected year
        $labels = [];
        $revenueData = [];
        $bookingsData = [];
        for ($m = 1; $m <= 12; $m++) {
            $key = sprintf('%d-%02d', $selectedYear, $m);
            $labels[]       = Carbon::create($selectedYear, $m, 1)->format('M');
            $revenueData[]  = (float) ($monthlyRevenue[$key] ?? 0);
            $bookingsData[] = (int)   ($monthlyBookings[$key] ?? 0);
        }

        // Available years for the selector (from first booking year to current)
        $isPostgres = config('database.default') === 'pgsql';
        $firstYear = (int) (Booking::selectRaw($isPostgres
            ? 'EXTRACT(YEAR FROM created_at) as year'
            : 'YEAR(created_at) as year')
            ->orderBy('year')->value('year') ?? now()->year);
        $yearOptions = range($firstYear, now()->year);

        // Booking status breakdown (donut)
        $bookingStatuses = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Room type revenue (bar) — join via rooms table
        $roomTypeRevenue = Booking::join('bills', 'bookings.id', '=', 'bills.booking_id')
            ->join('rooms', 'bookings.room_number', '=', 'rooms.room_number')
            ->selectRaw('rooms.room_type, SUM(bills.total_amount) as total')
            ->groupBy('rooms.room_type')
            ->pluck('total', 'room_type');

        // Top 5 rooms by revenue
        $topRooms = Booking::join('bills', 'bookings.id', '=', 'bills.booking_id')
            ->selectRaw('bookings.room_number, SUM(bills.total_amount) as total')
            ->groupBy('bookings.room_number')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Amenity vs Service revenue (all time)
        $allServiceRequests = \App\Models\ServiceRequest::whereIn('status', ['approved', 'completed'])->get();
        $amenityTypes = ['amenity', 'amenities', 'extras'];
        $amenityRevenue = $allServiceRequests->filter(fn($r) => in_array($r->service_type, $amenityTypes))->sum('amount');
        $serviceRevenue = $allServiceRequests->filter(fn($r) => !in_array($r->service_type, $amenityTypes))->sum('amount');

        return view('reports.index', compact(
            'totalRevenue', 'totalPaid', 'totalUnpaid',
            'totalBookings', 'totalRooms', 'occupiedRooms', 'occupancyRate',
            'labels', 'revenueData', 'bookingsData',
            'bookingStatuses', 'roomTypeRevenue', 'topRooms',
            'amenityRevenue', 'serviceRevenue'
        ));
    }

    public function bookings(Request $request)
    {
        // Default to today's date
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        // Filter by booking creation time (when the booking was made), not check-in date
        $query = Booking::with('bill')
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Apply shift filter if selected (based on when booking was created)
        if ($request->filled('shift')) {
            $shift = $request->shift;
            $query->where(function($q) use ($shift) {
                switch ($shift) {
                    case 'morning': // 8:00 AM - 4:00 PM
                        $q->whereTime('created_at', '>=', '08:00:00')
                          ->whereTime('created_at', '<', '16:00:00');
                        break;
                    case 'evening': // 4:00 PM - 12:00 AM
                        $q->whereTime('created_at', '>=', '16:00:00')
                          ->whereTime('created_at', '<=', '23:59:59');
                        break;
                    case 'night': // 12:00 AM - 8:00 AM
                        $q->whereTime('created_at', '>=', '00:00:00')
                          ->whereTime('created_at', '<', '08:00:00');
                        break;
                }
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        $stats = [
            'total' => $bookings->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'checked_in' => $bookings->where('status', 'checked_in')->count(),
            'checked_out' => $bookings->where('status', 'checked_out')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];

        return view('reports.bookings', compact('bookings', 'stats', 'startDate', 'endDate'));
    }

    public function revenue(Request $request)
    {
        // Default to today's date
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::today()->startOfDay();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::today()->endOfDay();

        $query = Bill::with('booking')
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Apply shift filter if selected
        if ($request->filled('shift')) {
            $shift = $request->shift;
            $query->where(function($q) use ($shift) {
                switch ($shift) {
                    case 'morning': // 8:00 AM - 4:00 PM
                        $q->whereTime('created_at', '>=', '08:00:00')
                          ->whereTime('created_at', '<', '16:00:00');
                        break;
                    case 'evening': // 4:00 PM - 12:00 AM
                        $q->whereTime('created_at', '>=', '16:00:00')
                          ->whereTime('created_at', '<=', '23:59:59');
                        break;
                    case 'night': // 12:00 AM - 8:00 AM
                        $q->whereTime('created_at', '>=', '00:00:00')
                          ->whereTime('created_at', '<', '08:00:00');
                        break;
                }
            });
        }

        $bills = $query->orderBy('created_at', 'desc')->get();

        // Amenity vs Service revenue — apply same date + shift filter as bills
        $srQuery = \App\Models\ServiceRequest::whereIn('status', ['approved', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('shift')) {
            $shift = $request->shift;
            $srQuery->where(function($q) use ($shift) {
                switch ($shift) {
                    case 'morning':
                        $q->whereTime('created_at', '>=', '08:00:00')
                          ->whereTime('created_at', '<', '16:00:00');
                        break;
                    case 'evening':
                        $q->whereTime('created_at', '>=', '16:00:00')
                          ->whereTime('created_at', '<=', '23:59:59');
                        break;
                    case 'night':
                        $q->whereTime('created_at', '>=', '00:00:00')
                          ->whereTime('created_at', '<', '08:00:00');
                        break;
                }
            });
        }

        $serviceRequestsInPeriod = $srQuery->get();

        $amenityTypes = ['amenity', 'amenities', 'extras'];
        $amenityRevenue = $serviceRequestsInPeriod
            ->filter(fn($r) => in_array($r->service_type, $amenityTypes))
            ->sum('amount');
        $serviceRevenue = $serviceRequestsInPeriod
            ->filter(fn($r) => !in_array($r->service_type, $amenityTypes))
            ->sum('amount');

        $stats = [
            'total_revenue'   => $bills->sum('total_amount'),
            'paid'            => $bills->filter(fn($b) => (float)$b->paid_amount >= (float)$b->total_amount && $b->total_amount > 0)->sum('total_amount'),
            'unpaid'          => $bills->filter(fn($b) => (float)$b->paid_amount <= 0)->sum('total_amount'),
            'partial'         => $bills->filter(fn($b) => (float)$b->paid_amount > 0 && (float)$b->paid_amount < (float)$b->total_amount)->sum('total_amount'),
            'bills_count'     => $bills->count(),
            'amenity_revenue' => $amenityRevenue,
            'service_revenue' => $serviceRevenue,
        ];

        return view('reports.revenue', compact('bills', 'stats', 'startDate', 'endDate'));
    }

    public function occupancy(Request $request)
    {
        // Default to today's date
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date) 
            : Carbon::today();
        
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date) 
            : Carbon::today()->endOfDay();

        $totalRooms = Room::count();
        $dateRange = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->toDateString();

            // Count unique rooms occupied on this date by active bookings
            $occupiedRooms = Booking::whereIn('status', ['checked_in', 'confirmed'])
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->pluck('room_number')
                ->unique()
                ->count();

            $dateRange[] = [
                'date'           => $currentDate->copy(),
                'occupied'       => $occupiedRooms,
                'available'      => $totalRooms - $occupiedRooms,
                'occupancy_rate' => $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0,
            ];

            $currentDate->addDay();
        }

        $avgOccupancy = collect($dateRange)->avg('occupancy_rate');

        return view('reports.occupancy', compact('dateRange', 'totalRooms', 'avgOccupancy', 'startDate', 'endDate'));
    }

    public function rooms(Request $request)
    {
        $rooms = Room::all();

        // Group stats by room type
        $typeStats = $rooms->groupBy('room_type')->map(function ($typeRooms) {
            $roomNumbers = $typeRooms->pluck('room_number');

            $bookings = Booking::whereIn('room_number', $roomNumbers)
                ->where('status', '!=', 'cancelled')
                ->with('bill')
                ->get();

            $totalRevenue   = $bookings->sum(fn($b) => $b->bill?->total_amount ?? 0);
            $totalBookings  = $bookings->count();
            $checkedOut     = $bookings->where('status', 'checked_out')->count();
            $avgNights      = $bookings->avg(fn($b) => max(1, \Carbon\Carbon::parse($b->check_in)->diffInDays($b->check_out))) ?? 0;
            $avgRevPerBooking = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;

            return [
                'room_type'          => $typeRooms->first()->room_type,
                'room_count'         => $typeRooms->count(),
                'rate_per_night'     => $typeRooms->first()->rate_per_night,
                'total_bookings'     => $totalBookings,
                'checked_out'        => $checkedOut,
                'total_revenue'      => $totalRevenue,
                'avg_revenue'        => $avgRevPerBooking,
                'avg_nights'         => round($avgNights, 1),
                'rooms'              => $typeRooms,
            ];
        })->sortByDesc('total_revenue')->values();

        return view('reports.rooms', compact('typeStats'));
    }

    // apply shift filter to query
    private function applyShiftFilter($query, $shift, $column = 'created_at')
    {
        switch ($shift) {
            case 'morning': // 8:00 AM - 4:00 PM
                $query->whereTime($column, '>=', '08:00:00')
                      ->whereTime($column, '<', '16:00:00');
                break;
            case 'evening': // 4:00 PM - 12:00 AM
                $query->whereTime($column, '>=', '16:00:00')
                      ->whereTime($column, '<', '24:00:00');
                break;
            case 'night': // 12:00 AM - 8:00 AM
                $query->whereTime($column, '>=', '00:00:00')
                      ->whereTime($column, '<', '08:00:00');
                break;
        }
        
        return $query;
    }
}
